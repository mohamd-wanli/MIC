
import re
import unicodedata
import threading
from datetime import date

import cv2
import numpy as np

from fastapi import FastAPI, UploadFile, File, HTTPException
from paddleocr import PaddleOCR


app = FastAPI(title="MIC Syrian ID OCR API")

# Load the Arabic OCR model once when the service starts.
# The model is kept in memory for subsequent requests.
ocr = PaddleOCR(
    lang="ar",
    use_doc_orientation_classify=False,
    use_doc_unwarping=False,
    text_det_limit_type="max",
    text_det_limit_side_len=960,
    cpu_threads=4,
    use_textline_orientation=False,
    enable_mkldnn=False,
    device="cpu"
)

ocr_lock = threading.Lock()


def normalize_arabic(value):
    value = unicodedata.normalize("NFKC", str(value))
    value = value.replace("ـ", "")

    value = re.sub(r"[\u064B-\u065F\u0670]", "", value)

    value = value.translate(str.maketrans({
        "أ": "ا",
        "إ": "ا",
        "آ": "ا",
        "ى": "ي"
    }))

    value = re.sub(r"\s+", " ", value)

    return value.strip()


def normalize_digits(value):
    return str(value).translate(str.maketrans(
        "٠١٢٣٤٥٦٧٨٩۰۱۲۳۴۵۶۷۸۹",
        "01234567890123456789"
    ))


def build_rows(texts, scores, boxes):
    items = []

    for text, score, box in zip(texts, scores, boxes):
        if not text or len(box) < 4:
            continue

        x1, y1, x2, y2 = map(float, box)

        items.append({
            "text": str(text),
            "confidence": float(score),
            "bbox": [int(x1), int(y1), int(x2), int(y2)],
            "cx": (x1 + x2) / 2,
            "cy": (y1 + y2) / 2,
            "height": y2 - y1
        })

    items.sort(key=lambda item: item["cy"])

    rows = []

    for item in items:
        matching_row = None

        for row in rows:
            threshold = max(
                20,
                min(item["height"], row["height"]) * 0.65
            )

            if abs(item["cy"] - row["cy"]) <= threshold:
                matching_row = row
                break

        if matching_row is None:
            rows.append({
                "items": [item],
                "cy": item["cy"],
                "height": item["height"]
            })
        else:
            matching_row["items"].append(item)

            matching_row["cy"] = sum(
                x["cy"] for x in matching_row["items"]
            ) / len(matching_row["items"])

    output = []

    for row in rows:
        # The value is usually to the left of its Arabic label.
        line_items = sorted(row["items"], key=lambda x: x["bbox"][0])

        output.append({
            "text": normalize_arabic(
                " ".join(x["text"] for x in line_items)
            ),
            "confidence": sum(
                x["confidence"] for x in line_items
            ) / len(line_items),
            "boxes": [
                x["bbox"] for x in line_items
            ]
        })

    return output


def extract_label_value(rows, pattern):
    for row in rows:
        text = row["text"]

        match = re.search(pattern, text)

        if not match:
            continue

        value = (
            text[:match.start()] + " " + text[match.end():]
        )

        value = re.sub(r"^[\s:：،\-]+|[\s:：،\-]+$", "", value)
        value = re.sub(r"\s+", " ", value).strip()

        if value:
            return {
                "value": value,
                "confidence": round(row["confidence"], 3)
            }

    return {
        "value": None,
        "confidence": None
    }


def parse_birth_date(value):
    if not value:
        return None

    value = normalize_digits(value)

    match = re.search(
        r"(?<!\d)(\d{1,4})\s*[-/.]\s*(\d{1,2})\s*[-/.]\s*(\d{1,4})(?!\d)",
        value
    )

    if not match:
        return None

    a, b, c = match.groups()

    try:
        if len(a) == 4:
            year, month, day = int(a), int(b), int(c)
        else:
            day, month, year = int(a), int(b), int(c)

        return date(year, month, day).isoformat()

    except ValueError:
        return None


def extract_fields(rows):
    first = extract_label_value(
        rows, r"الاسم\s*[:：]?"
    )

    father = extract_label_value(
        rows, r"اسم\s*الاب\s*[:：]?"
    )

    last = extract_label_value(
        rows, r"النسبة\s*[:：]?"
    )

    mother = extract_label_value(
        rows, r"اسم\s*ونسبة\s*الام\s*[:：]?"
    )

    birth = extract_label_value(
        rows, r"محل\s*و?\s*تاريخ\s*ا?ل?ولادة\s*[:：]?"
    )

    national = extract_label_value(
        rows, r"الرقم\s*الوطني\s*[:：]?"
    )

    birth_value = birth["value"] or ""

    birth_date = parse_birth_date(birth_value)

    place = re.sub(
        r"\d{1,4}\s*[-/.]\s*\d{1,2}\s*[-/.]\s*\d{1,4}",
        "",
        normalize_digits(birth_value)
    ).strip(" :-،")

    national_digits = re.sub(
        r"\D", "", normalize_digits(national["value"] or "")
    )

    if not (8 <= len(national_digits) <= 18):
        national_digits = None

    return {
        "firstname": first,
        "fathername": father,
        "lastname": last,
        "mothername": mother,

        # Laravel's existing date_of_birth field stores place of birth.
        "place_of_birth": {
            "value": place or None,
            "confidence": birth["confidence"]
        },

        "birth_date": {
            "value": birth_date,
            "confidence": birth["confidence"]
        },

        "national_number": {
            "value": national_digits,
            "confidence": national["confidence"]
        },

        # There is no clearly printed gender field on the supplied front.
        "gender": {
            "value": None,
            "confidence": None
        }
    }



def recover_digits(image, rows, fields):
    """Match Windows OCR digits only to the same horizontal band as an Arabic label."""
    import base64
    import subprocess
    from pathlib import Path

    labels = {
        "birth_date": r"تاريخ\s*ا?ل?ولادة",
        "national_number": r"الرقم\s*الوطني",
    }
    targets = {}
    for key, pattern in labels.items():
        if fields[key]["value"]:
            continue
        for row in rows:
            if re.search(pattern, row["text"]):
                targets[key] = row["boxes"]
                break
    if not targets:
        return

    try:
        script = Path(__file__).with_name("read_digits.ps1").read_text(encoding="ascii")
        ok, png = cv2.imencode(".png", image)
        if not ok:
            return
        result = subprocess.run(
            ["powershell.exe", "-NoProfile", "-NonInteractive", "-Command", script],
            input=base64.b64encode(png), capture_output=True, timeout=12,
            creationflags=subprocess.CREATE_NO_WINDOW, check=True
        )
        lines = result.stdout.decode("ascii").splitlines()
        for key, boxes in targets.items():
            candidates = set()
            for line in lines:
                y, sep, digits = line.partition("|")
                if not sep or not y.isdigit() or not any(b[1] <= int(y) <= b[3] for b in boxes):
                    continue
                digits = digits.replace(" ", "")
                if key == "birth_date":
                    value = parse_birth_date(digits)
                else:
                    value = digits if re.fullmatch(r"[0-9]{8,18}", digits) else None
                if value:
                    candidates.add(value)
            if len(candidates) == 1:
                fields[key] = {"value": candidates.pop(), "confidence": None}
    except (OSError, UnicodeError, subprocess.SubprocessError):
        return


@app.get("/health")
def health():
    return {"status": "ok", "ocr": "ready"}


@app.post("/ocr")
def scan_id(file: UploadFile = File(...)):
    if file.content_type not in {
        "image/jpeg",
        "image/png",
        "image/webp"
    }:
        raise HTTPException(
            status_code=415,
            detail="Please upload a JPG, PNG or WEBP image."
        )

    image_bytes = file.file.read(8 * 1024 * 1024 + 1)

    if len(image_bytes) > 8 * 1024 * 1024:
        raise HTTPException(
            status_code=413,
            detail="Image is larger than 8 MB."
        )

    image = cv2.imdecode(
        np.frombuffer(image_bytes, dtype=np.uint8),
        cv2.IMREAD_COLOR
    )

    if image is None:
        raise HTTPException(
            status_code=400,
            detail="Could not read the uploaded image."
        )

    height, width = image.shape[:2]

    if width * height > 20_000_000:
        raise HTTPException(
            status_code=400,
            detail="Image dimensions are too large."
        )

    try:
        with ocr_lock:
            predictions = list(ocr.predict(image))

        if not predictions:
            raise HTTPException(
                status_code=422,
                detail="No text was detected."
            )

        result = predictions[0].json

        if isinstance(result, str):
            import json
            result = json.loads(result)

        data = result.get("res", result)

        texts = data.get("rec_texts", [])
        scores = data.get("rec_scores", [])
        boxes = data.get("rec_boxes", [])

        rows = build_rows(texts, scores, boxes)
        fields = extract_fields(rows)
        recover_digits(image, rows, fields)

        return {
            "success": True,
            "fields": fields,
            "raw_text": "\n".join(row["text"] for row in rows),
            "lines": rows
        }

    except HTTPException:
        raise

    except Exception as error:
        print("OCR processing error:", str(error))

        raise HTTPException(
            status_code=500,
            detail="OCR processing failed. Check the server log."
        )




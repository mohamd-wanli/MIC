(() => {
    const form = document.getElementById('studentMainForm');
    const status = document.getElementById('ocr_status');
    const camera = document.getElementById('student_id_image');
    const gallery = document.getElementById('student_id_gallery');
    const scan = document.getElementById('scan_id_button');
    const choose = document.getElementById('choose_id_button');
    scan.onclick = () => camera.click();
    choose.onclick = () => gallery.click();

    function show(message, color) {
        status.className = 'mt-3 alert alert-' + color;
        status.textContent = message;
    }

    async function prepare(file) {
        const image = new Image();
        const url = URL.createObjectURL(file);
        try {
            image.src = url;
            await image.decode();
            const ratio = Math.min(1, 1800 / Math.max(image.naturalWidth, image.naturalHeight));
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(image.naturalWidth * ratio);
            canvas.height = Math.round(image.naturalHeight * ratio);
            canvas.getContext('2d').drawImage(image, 0, 0, canvas.width, canvas.height);
            const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', 0.94));
            if (blob) return blob;
        } catch {
            if (/^image\/(jpeg|webp|png)$/.test(file.type) && file.size < 8 * 1024 * 1024) return file;
        } finally {
            URL.revokeObjectURL(url);
        }
        throw new Error('تعذر فتح الصورة. اختر صورة JPG أو PNG.');
    }

    async function read() {
        const file = this.files[0];
        if (!file) return;
        this.value = '';
        scan.disabled = choose.disabled = true;
        show('جاري قراءة البطاقة…', 'info');
        try {
            const body = new FormData();
            const photo = await prepare(file);
            body.append('image', photo, 'scan.' + photo.type.split('/')[1]);
            body.append('_token', form.elements.namedItem('_token').value);
            const response = await fetch(status.dataset.url, {
                method: 'POST', body, headers: {Accept: 'application/json'}
            });
            if ([401, 419].includes(response.status)) throw new Error('انتهت الجلسة. سجّل الدخول مجدداً.');
            const result = await response.json().catch(() => null);
            if (!response.ok || !result?.success) {
                throw new Error(result?.message || 'تعذر قراءة الصورة. تحقق من اتصال الخادم.');
            }
            const values = {};
            for (const key of ['firstname','fathername','lastname','mothername','birth_date','national_number','gender','place_of_birth']) {
                const field = result.fields[key];
                const value = typeof field === 'object' ? field?.value : field;
                if (typeof value !== 'string' || !value.trim()) continue;
                const name = key === 'place_of_birth' ? 'date_of_birth' : key;
                if (form.elements.namedItem(name)) values[name] = value.trim();
            }
            if (!Object.keys(values).length) throw new Error('لم تُقرأ أي بيانات. قرّب البطاقة وأعد التصوير بإضاءة واضحة.');
            const names = ['firstname','fathername','lastname'];
            if (names.some(k => values[k])) {
                values.fullname = names.map(k => values[k] || form.elements.namedItem(k).value).filter(Boolean).join(' ');
            }
            if (Object.entries(values).some(([k,v]) => {
                const old = form.elements.namedItem(k).value;
                return old && old !== v;
            }) && !confirm('تختلف بعض البيانات الحالية عن البطاقة. هل تريد استبدال الحقول المقروءة؟')) {
                show('لم يتم تعديل البيانات.', 'info');
                return;
            }
            for (const [k,v] of Object.entries(values)) form.elements.namedItem(k).value = v;
            show('راجع البيانات قبل الحفظ، خصوصاً الرقم الوطني وتاريخ الميلاد. الحقول غير المقروءة بقيت كما هي.', 'success');
        } catch (error) {
            show(error.message, 'danger');
        } finally {
            scan.disabled = choose.disabled = false;
        }
    }
    camera.onchange = gallery.onchange = read;
})();

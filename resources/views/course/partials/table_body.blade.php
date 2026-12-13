@forelse ($courses as $course)
    <tr class="row-clickable" data-url="{{ route('showcourse', ['id' => $course->id]) }}">
        <td>
            <input type="checkbox"
                   name="selected_courses[]"
                   value="{{ $course->id }}"
                   class="form-check-input course-checkbox"
                   style="cursor: pointer;"
                   {{ in_array($course->id, session('selected_courses', [])) ? 'checked' : '' }}>
        </td>
        <td>
            @php $department = $departments->where('id', $course->dep_id)->first(); @endphp
            @if($department)
                <span class="badge-modern badge-primary">{{ $department->name }}</span>
            @else
                <span class="text-muted">—</span>
            @endif
        </td>
        <td>
            @php $subject = $subjects->where('id', $course->subject_id)->first(); @endphp
            @if($subject)
                <a href="{{ route('showcourse', ['id' => $course->id]) }}" class="fw-bold text-decoration-none" style="color: #1b2a4a;">
                    {{ $subject->name }}
                </a>
            @else
                <span class="text-muted">—</span>
            @endif
        </td>
        <td>
            <span style="font-weight: 700; color: #4f46e5; font-family: monospace;">
                {{ $course->coursenumber }}
            </span>
        </td>
        <td>
            @if($course->page_number)
                <span class="badge-modern badge-success">
                    {{ $course->page_number }}
                </span>
            @else
                <span class="text-muted">—</span>
            @endif
        </td>
        <td>{{ $course->start_date ?: '—' }}</td>
        <td>
            @if($course->days_of_course)
                @php $days = explode(',', $course->days_of_course); @endphp
                @foreach($days as $day)
                    <span class="day-tag-modern">{{ trim($day) }}</span>
                @endforeach
            @else
                <span class="text-muted">—</span>
            @endif
        </td>
        <td>
            <div class="d-inline-flex align-items-center gap-1 flex-wrap justify-content-center">
                @can('تفاصيل دورة')
                    <a href="{{ route('showcourse', ['id' => $course->id]) }}" class="table-action-btn view-btn">
                        <i class="fas fa-eye"></i> تفاصيل
                    </a>
                @endcan
                @can('تعديل دورة')
                    <a href="{{ route('editcourse', ['id' => $course->id]) }}" class="table-action-btn edit-btn">
                        <i class="fas fa-edit"></i> تعديل
                    </a>
                @endcan
                <button type="button" class="table-action-btn delete-btn delete-course" data-id="{{ $course->id }}">
                    <i class="fas fa-trash-alt"></i> حذف
                </button>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8">
            <div class="empty-state-modern">
                <i class="fas fa-inbox"></i>
                <h5>لا توجد دورات مطابقة</h5>
                <p>حاول تعديل معايير البحث أو إضافة دورة جديدة</p>
            </div>
        </td>
    </tr>
@endforelse

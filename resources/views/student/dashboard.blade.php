@extends('layouts.student') {{-- Assuming you have a student layout --}}

@section('title', 'My Grades')

@section('content')

<section class="content py-3">
    <div class="card shadow-lg mb-4 border-left-primary">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0">Student Academic Information</h5>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-lg-7 col-md-12 mb-3 mb-lg-0"> {{-- Takes more space on larger screens --}}
                    <h6 class="text-primary mb-3">Personal & Program Details</h6>
                    <div class="row g-2"> {{-- Grid gutter for small spacing --}}
                        <div class="col-sm-6">
                            <p class="mb-0 small"><strong>ID No:</strong> <span class="text-dark">{{ $student->student_id }}</span></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0 small"><strong>Name:</strong> <span class="text-dark">{{ $student->last_name }}, {{ $student->first_name }} {{ $student->middle_name ? $student->middle_name : '' }}</span></p>
                        </div>

                        <div class="col-sm-6">
                            <p class="mb-0 small"><strong>Major:</strong> <span class="text-dark">{{ $student->major ?? 'N/A' }}</span></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0 small"><strong>Year Level:</strong> <span class="text-dark">{{ $student->year_level ?? 'N/A' }}</span></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0 small"><strong>Section:</strong> <span class="text-dark">{{ $student->section ?? 'N/A' }}</span></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-md-12">
                    <h6 class="text-primary mb-3 text-lg-end">Grade Status Legend</h6>
                    {{-- REVISED LEGEND LAYOUT AND DESIGN --}}
                    <div class="legend-box p-3 border rounded bg-light-subtle">
                        <div class="row g-2 justify-content-center justify-content-lg-end"> {{-- Uses Bootstrap grid for flexible alignment --}}
                            <div class="col-auto mb-1"> {{-- col-auto makes column fit content, mb-1 for small vertical spacing when wrapped --}}
                                <span class="badge bg-success text-white py-2 px-3 shadow-sm d-flex align-items-center justify-content-center" style="min-width: 130px; height: 38px; font-size: 0.9em;">Taken/Passed</span>
                            </div>
                            <div class="col-auto mb-1">
                                <span class="badge bg-secondary text-white py-2 px-3 shadow-sm d-flex align-items-center justify-content-center" style="min-width: 130px; height: 38px; font-size: 0.9em;">Incomplete (INC)</span>
                            </div>
                            <div class="col-auto mb-1">
                                <span class="badge bg-dark text-white py-2 px-3 shadow-sm d-flex align-items-center justify-content-center" style="min-width: 130px; height: 38px; font-size: 0.9em;">DRP/NG/NFE</span>
                            </div>
                            <div class="col-auto mb-1">
                                <span class="badge text-dark bg-warning py-2 px-3 shadow-sm d-flex align-items-center justify-content-center" style="min-width: 130px; height: 38px; font-size: 0.9em;">No Grade Yet</span>
                            </div>
                            <div class="col-auto mb-1">
                                <span class="badge bg-danger text-white py-2 px-3 shadow-sm d-flex align-items-center justify-content-center" style="min-width: 130px; height: 38px; font-size: 0.9em;">Failed</span>
                            </div>
                        </div>
                    </div>
                    {{-- END REVISED LEGEND --}}
                </div>
            </div>
        </div>
        <div class="card-footer bg-light border-top d-flex justify-content-between align-items-center py-2 px-3">
            {{-- School Year Filter Dropdown --}}
            <div class="form-group mb-0">
                <label for="schoolYearSelect" class="small text-muted me-2">Filter by School Year:</label>
                <select class="form-select form-select-sm d-inline-block w-auto" id="schoolYearSelect" onchange="this.form.submit()">
                    @foreach($schoolYears as $sy)
                        <option value="{{ $sy->id }}" {{ $sy->id == $selectedSchoolYearId ? 'selected' : '' }}>
                            {{ $sy->school_year }} {{ $sy->semester }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex gap-2"> {{-- Flexbox to align buttons horizontally --}}
                <button class="btn btn-primary btn-sm" id="printGradesBtn">
                    <i class="fas fa-print me-2"></i> Print All Grades
                </button>
                <button class="btn btn-info btn-sm text-white" id="feedbackBtn">
                    <i class="fas fa-comment-dots me-2"></i> Provide Feedback
                </button>
            </div>
        </div>
    </div>
    {{-- Add a hidden form for the dropdown to submit --}}
    <form id="filterForm" action="{{ route('studentdashboard') }}" method="GET" style="display: none;">
        <input type="hidden" name="school_year_id" id="hiddenSchoolYearInput">
    </form>

    {{-- Grades Table Cards per Semester --}}
    @if($gradesBySemester->isEmpty())
        <div class="card shadow-lg">
            <div class="card-body">
                <p class="text-center text-muted py-4">No grades available for display for the selected school year.</p>
            </div>
        </div>
    @else
        @foreach($gradesBySemester as $semesterLabel => $semesterGrades)
        <div class="card shadow-lg mb-4 grade-semester-card">
            <div class="card-header bg-white">
                <h5 class="mb-0 text-dark">{{ $semesterGrades->first()->schoolYear->school_year }} - {{ $semesterGrades->first()->schoolYear->semester }}</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover" style="font-size: 0.9em;">
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Title</th>
                                <th class="text-center">Prelim</th>
                                <th class="text-center">Midterm</th>
                                <th class="text-center">Prefinal</th>
                                <th class="text-center">Final</th>
                                <th class="text-center">Final Average</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($semesterGrades as $grade)
                                @php
                                    $gradeClass = '';
                                    $displayRemarks = $grade->status;

                                    if ($grade->status == 'INC') {
                                        $gradeClass = 'table-secondary';
                                    } elseif (in_array($grade->status, ['DRP', 'DROP', 'NG', 'NFE'])) {
                                        $gradeClass = 'table-dark text-white';
                                        $displayRemarks = 'DRP/NG/NFE';
                                    } elseif ($grade->status == 'Failed' || ($grade->final_average > 0 && $grade->final_average < 75)) {
                                        $gradeClass = 'table-danger';
                                    } elseif ($grade->status == 'Passed' || $grade->final_average >= 75) {
                                        $gradeClass = 'table-success';
                                    } elseif ($grade->final_average === 0 || $grade->status == 'No Grade Yet') {
                                        $gradeClass = 'table-warning';
                                        $displayRemarks = 'No Grade Yet';
                                    } else {
                                        $gradeClass = 'table-info';
                                    }
                                @endphp
                                <tr class="{{ $gradeClass }}">
                                    <td>{{ $grade->subject->course_no }}</td>
                                    <td>{{ $grade->subject->descriptive_title }}</td>
                                    <td class="text-center">{{ $grade->prelim_grade === 0 ? '-' : ($grade->prelim_grade ?? '-') }}</td>
                                    <td class="text-center">{{ $grade->midterm_grade === 0 ? '-' : ($grade->midterm_grade ?? '-') }}</td>
                                    <td class="text-center">{{ $grade->prefinal_grade === 0 ? '-' : ($grade->prefinal_grade ?? '-') }}</td>
                                    <td class="text-center">{{ $grade->final_grade === 0 ? '-' : ($grade->final_grade ?? '-') }}</td>
                                    <td class="text-center"><strong>{{ $grade->final_average === 0 ? '-' : ($grade->final_average ?? '-') }}</strong></td>
                                    <td>
                                        <span class="badge {{
                                                $gradeClass == 'table-success' ? 'bg-success' :
                                                ($gradeClass == 'table-danger' ? 'bg-danger' :
                                                ($gradeClass == 'table-secondary' ? 'bg-secondary' :
                                                ($gradeClass == 'table-dark text-white' ? 'bg-dark' :
                                                ($gradeClass == 'table-warning' ? 'text-dark' : 'bg-info'))))
                                            }}"
                                            @if($gradeClass == 'table-warning') style="background-color: #ffc107;" @endif>
                                            {{ $displayRemarks }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endforeach
    @endif

    {{-- Feedback Section (unchanged) --}}
    </div>
</section>

{{-- Print Confirmation Modal (unchanged) --}}
<div class="modal fade" id="printConfirmationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Printing Notice</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning border-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Important:</strong> Printing grades without official approval from your Program Head may result in academic penalties.
                </div>
                <p>By proceeding, you acknowledge that:</p>
                <ul>
                    <li>This is an unofficial grade report.</li>
                    <li>Official documents require Program Head approval.</li>
                    <li>Unauthorized use may violate academic policies.</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmPrintButton">I Understand - Print Anyway</button>
            </div>
        </div>
    </div>
</div>

{{-- NEW: Feedback Modal with Anonymous Option --}}
<div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="feedbackModalLabel">Provide Feedback</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="feedbackForm">
                    <div class="mb-3">
                        <p class="fw-bold">How satisfied are you with the platform and your grades?</p>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="satisfaction" id="verySatisfied" value="Very Satisfied" required>
                            <label class="form-check-label" for="verySatisfied">
                                Very Satisfied
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="satisfaction" id="satisfied" value="Satisfied">
                            <label class="form-check-label" for="satisfied">
                                Satisfied
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="satisfaction" id="neutral" value="Neutral">
                            <label class="form-check-label" for="neutral">
                                Neutral
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="satisfaction" id="unsatisfied" value="Unsatisfied">
                            <label class="form-check-label" for="unsatisfied">
                                Unsatisfied
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="satisfaction" id="veryUnsatisfied" value="Very Unsatisfied">
                            <label class="form-check-label" for="veryUnsatisfied">
                                Very Unsatisfied
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="feedbackComments" class="form-label">Comments (Optional)</label>
                        <textarea class="form-control" id="feedbackComments" rows="3"></textarea>
                    </div>
                    {{-- NEW: Anonymous submission checkbox --}}
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="anonymousCheckbox">
                        <label class="form-check-label" for="anonymousCheckbox">
                            Submit anonymously
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submitFeedbackBtn">Submit Feedback</button>
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script>
    function showPrintConfirmationModal() {
        const modalEl = document.getElementById('printConfirmationModal');
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    }

    function showFeedbackModal() {
        const modalEl = document.getElementById('feedbackModal');
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    }

    function printGradesContent() {
        const modalEl = document.getElementById('printConfirmationModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) {
            modal.hide();
        }

        const studentName = "{{ $student->last_name }}, {{ $student->first_name }} {{ $student->middle_name ? $student->middle_name . ' ' : '' }}";
        const studentId = "{{ $student->student_id }}";
        const programEnrolled = "{{ $student->program_enrolled }}";
        const major = "{{ $student->major ?? 'N/A' }}";
        const yearLevel = "{{ $student->year_level ?? 'N/A' }}";
        const section = "{{ $student->section ?? 'N/A' }}";

        const schoolName = "IBA College of Mindanao Inc.";
        const schoolAddress = "Purok 21, Poblacion, Valencia City, Bukidnon";
        const schoolContact = "irenebantonio3@gmail.com";

        const gradesSemesterCards = document.querySelectorAll('.grade-semester-card');
        let gradesContentHtml = '';

        if (gradesSemesterCards.length > 0) {
            gradesSemesterCards.forEach(card => {
                const clonedCard = card.cloneNode(true);
                clonedCard.classList.remove('card-shadow-lg', 'mb-4');
                const table = clonedCard.querySelector('table');
                if (table) {
                    table.style.width = '100%';
                }
                gradesContentHtml += clonedCard.outerHTML;
            });
        } else {
            gradesContentHtml = `<p class="text-center text-muted">No grades available for display at this time.</p>`;
        }


        const printWindow = window.open('', '_blank');
        printWindow.document.open();

        let headContent = `
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Grade Report for ${studentName}</title>
            `;
        document.querySelectorAll('link[rel="stylesheet"]').forEach(link => {
            headContent += `<link rel="stylesheet" href="${link.href}">`;
        });
        headContent += `
            <style>
                body { padding: 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; line-height: 1.6; }
                .report-header { text-align: center; margin-bottom: 25px; }
                .report-header h2 { color: #0056b3; font-weight: 700; margin-bottom: 5px; font-size: 1.5em; }
                .report-header p { margin-bottom: 2px; font-size: 0.9em; }
                .student-info-print { margin-bottom: 25px; border: 1px solid #cce5ff; padding: 15px; border-radius: 8px; background-color: #e6f3ff; font-size: 0.9em; }
                .student-info-print p { margin-bottom: 5px; }
                .student-info-print strong { color: #004085; }

                .legend-print { margin-top: 20px; margin-bottom: 20px; text-align: right; font-size: 0.85em; }
                .legend-print .badge { padding: 4px 8px; border-radius: 3px; font-weight: normal; margin-left: 5px; }

                .table { width: 100%; border-collapse: collapse; margin-top: 15px; table-layout: fixed; }
                .table th, .table td { border: 1px solid #dee2e6; padding: 8px; text-align: left; vertical-align: middle; word-wrap: break-word; }
                .table thead th { background-color: #f0f8ff !important; color: #495057 !important; font-weight: bold; }
                .table tbody tr:nth-of-type(even) { background-color: #fbfdff; }
                .table td.text-center { text-align: center; }

                /* Grade row colors for print */
                .table-danger { background-color: #f8d7da !important; color: #721c24 !important; }
                .table-success { background-color: #d4edda !important; color: #155724 !important; }
                .table-warning { background-color: #fff3cd !important; color: #856404 !important; } /* For 'No Grade Yet' */
                .table-secondary { background-color: #e2e3e5 !important; color: #383d41 !important; } /* For INC */
                .table-dark { background-color: #d6d8d9 !important; color: #1b1e21 !important; } /* For DRP/NG/NFE */
                .table-info { background-color: #d1ecf1 !important; color: #0c5460 !important; } /* Generic fallback */


                .badge { padding: 5px 8px; border-radius: 4px; font-weight: bold; font-size: 0.8em; display: inline-block; min-width: 60px; text-align: center; white-space: nowrap; }
                .bg-success { background-color: #28a745 !important; color: #fff !important; }
                .bg-danger { background-color: #dc3545 !important; color: #fff !important; }
                .bg-warning { background-color: #ffc107 !important; color: #333 !important; }
                .bg-secondary { background-color: #6c757d !important; color: #fff !important; }
                .bg-dark { background-color: #343a40 !important; color: #fff !important; }
                .bg-info { background-color: #17a2b8 !important; color: #fff !important; }


                .watermark {
                    position: fixed;
                    opacity: 0.07;
                    font-size: 100px;
                    width: 100%;
                    text-align: center;
                    top: 40%;
                    left: 0;
                    transform: rotate(-30deg);
                    z-index: -1;
                    color: #ff0000;
                    pointer-events: none;
                    font-weight: bold;
                    text-transform: uppercase;
                }
                .footer { text-align: center; margin-top: 40px; font-size: 0.8em; color: #666; }
                .footer hr { border-top: 1px solid #ddd; margin-bottom: 15px; }

                /* Page break controls for semester cards */
                .grade-semester-card {
                    page-break-inside: avoid;
                    margin-bottom: 20px;
                    border: 1px solid #e0e0e0;
                    border-radius: 5px;
                }
                .grade-semester-card .card-header {
                    background-color: #f8f9fa !important;
                    border-bottom: 1px solid #e0e0e0;
                    padding: 10px 15px;
                }
                .grade-semester-card:not(:last-child) {
                    page-break-after: always;
                }

                @media print {
                    body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                    .table thead th { background-color: #f0f8ff !important; }
                    .student-info-print { background-color: #e6f3ff !important; border: 1px solid #cce5ff !important; }
                    .grade-semester-card .card-header { background-color: #f8f9fa !important; }
                }
            </style>
            `;


        printWindow.document.write(`
            <html>
            <head>${headContent}</head>
            <body>
                <div class="report-header">
                    <h2>${schoolName}</h2>
                    <p>${schoolAddress}</p>
                    <p>${schoolContact}</p>
                    <h3 class="mt-3 mb-1">Unofficial Grade Report</h3>
                    <p>${new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric', hour: 'numeric', minute: 'numeric' })}</p>
                </div>

                <div class="legend-print">
                    <strong>Legend:</strong>
                    <span class="badge bg-success">Taken/Passed</span>
                    <span class="badge bg-secondary">INC</span>
                    <span class="badge bg-dark">DRP/NG/NFE</span>
                    <span class="badge" style="background-color: #ffc107; color: #333;">No Grade Yet</span>
                    <span class="badge bg-danger">Failed</span>
                </div>

                <div class="watermark">UNOFFICIAL</div>

                ${gradesContentHtml}

                <div class="footer">
                    <hr>
                    <p><strong>Note:</strong> This document is for informational purposes only and is not valid without official stamp and Program Head signature.</p>
                    <p>Printed by: {{ auth()->user()->name }} on: ${new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric', hour: 'numeric', minute: 'numeric' })}</p>
                </div>

                <script>
                    window.onload = function() {
                        setTimeout(() => {
                            window.print();
                            window.close();
                        }, 500);
                    };
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const printBtn = document.getElementById('printGradesBtn');
        if (printBtn) {
            printBtn.addEventListener('click', showPrintConfirmationModal);
        }

        const confirmPrintBtn = document.getElementById('confirmPrintButton');
        if (confirmPrintBtn) {
            confirmPrintBtn.addEventListener('click', printGradesContent);
        }

        // Handle the school year filter dropdown change
        const schoolYearSelect = document.getElementById('schoolYearSelect');
        const hiddenSchoolYearInput = document.getElementById('hiddenSchoolYearInput');
        const filterForm = document.getElementById('filterForm');

        if (schoolYearSelect && hiddenSchoolYearInput && filterForm) {
            schoolYearSelect.addEventListener('change', function() {
                hiddenSchoolYearInput.value = this.value;
                filterForm.submit();
            });
        }
        
        // NEW: Feedback Button Event Listener
        const feedbackBtn = document.getElementById('feedbackBtn');
        if (feedbackBtn) {
            feedbackBtn.addEventListener('click', showFeedbackModal);
        }

        // NEW: Handle Feedback Form Submission
      // NEW: Handle Feedback Form Submission
const submitFeedbackBtn = document.getElementById('submitFeedbackBtn');
if (submitFeedbackBtn) {
    submitFeedbackBtn.addEventListener('click', function() {
        const satisfaction = document.querySelector('input[name="satisfaction"]:checked');
        const comments = document.getElementById('feedbackComments').value;
        const anonymousCheckbox = document.getElementById('anonymousCheckbox');
        
        if (satisfaction) {
            const feedbackData = {
                satisfaction: satisfaction.value,
                comments: comments,
            };

            // This is the crucial change:
            // Only add the 'anonymous' key if the checkbox is checked.
            if (anonymousCheckbox.checked) {
                feedbackData.anonymous = true;
            }
            
            fetch('{{ route('feedback.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                },
                body: JSON.stringify(feedbackData)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                alert(data.message);
                const modal = bootstrap.Modal.getInstance(document.getElementById('feedbackModal'));
                if (modal) {
                    modal.hide();
                }
                document.getElementById('feedbackForm').reset();
            })
            .catch((error) => {
                console.error('Error:', error);
                alert('There was an error submitting your feedback.');
            });
        } else {
            alert('Please select a satisfaction level.');
        }
    });
        }
    });
</script>
@endpush

@endsection

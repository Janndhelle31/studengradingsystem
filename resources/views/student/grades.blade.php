@extends('layouts.student')

@section('content')
<div class="container">
    <h1 class="mb-4 text-center">My Grades</h1>

    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-primary" onclick="confirmPrint()">
            <i class="fas fa-print me-2"></i>Print Grades
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @if($grades->isEmpty())
                <p class="text-center text-muted">No grades available.</p>
            @else
                <div class="table-responsive" id="gradesTable">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Title</th>
                                <th>Prelim</th>
                                <th>Midterm</th>
                                <th>Prefinal</th>
                                <th>Final</th>
                                <th>Final Average</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($grades as $grade)
                            <tr>
                                <td>{{ $grade->subject->course_no }}</td>
                                <td>{{ $grade->subject->descriptive_title }}</td>
                                <td><strong class="text-primary">{{ $grade->prelim_grade ?? 0 }}</strong></td>
                                <td><strong class="text-primary">{{ $grade->midterm_grade ?? 0 }}</strong></td>
                                <td><strong class="text-primary">{{ $grade->prefinal_grade ?? 0 }}</strong></td>
                                <td><strong class="text-primary">{{ $grade->final_grade ?? 0 }}</strong></td>
                                <td><strong class="text-success">{{ $grade->final_average }}</strong></td>
                                <td>
                                    @if($grade->status == 'INC')
                                        <span class="badge bg-success">{{ $grade->status }}</span>
                                    @elseif($grade->remarks == 'DROP')
                                        <span class="badge bg-danger">{{ $grade->status }}</span>
                                    @else
                                        <span class="badge bg-warning">{{ $grade->status }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="printConfirmationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Printing Notice</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Important:</strong> Printing grades without official approval from your Program Head may result in academic penalties.
                </div>
                <p>By proceeding, you acknowledge that:</p>
                <ul>
                    <li>This is an unofficial grade report</li>
                    <li>Official documents require Program Head approval</li>
                    <li>Unauthorized use may violate academic policies</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="printGrades()">I Understand - Print Anyway</button>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmPrint() {
        const modalEl = document.getElementById('printConfirmationModal');
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    }

    function printGrades() {
        const modalEl = document.getElementById('printConfirmationModal');
const modal = new bootstrap.Modal(modalEl);
        modal.hide();

        const printContent = document.getElementById('gradesTable').innerHTML;

        const printWindow = window.open('', '_blank');
        printWindow.document.open();
        printWindow.document.write(`
            <html>
            <head>
                <title>Grade Report</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                <style>
                    body { padding: 20px; font-family: Arial, sans-serif; }
                    .table { width: 100%; border-collapse: collapse; }
                    .table th, .table td { border: 1px solid #dee2e6; padding: 8px; }
                    .badge { padding: 5px; border-radius: 3px; color: white !important; }
                    .text-primary { color: #0d6efd !important; }
                    .text-success { color: #198754 !important; }
                    .bg-success { background-color: #198754 !important; }
                    .bg-danger { background-color: #dc3545 !important; }
                    .bg-warning { background-color: #ffc107 !important; color: #000 !important; }
                    .watermark { 
                        position: fixed; 
                        opacity: 0.2; 
                        font-size: 80px; 
                        width: 100%; 
                        text-align: center; 
                        top: 40%; 
                        transform: rotate(-30deg); 
                        z-index: -1;
                        color: red;
                    }
                    .header, .footer { text-align: center; }
                    .footer { margin-top: 30px; font-size: 0.9em; }
                </style>
            </head>
            <body>
                <div class="header">
                    <h2>Unofficial Grade Report</h2>
                    <p>Generated on: ${new Date().toLocaleDateString()}</p>
                </div>

                <div class="watermark">UNOFFICIAL</div>

                ${printContent}

                <div class="footer">
                    <hr>
                    <p><strong>Note:</strong> This document is not valid without official stamp and Program Head signature.</p>
                    <p>Printed by: {{ auth()->user()->name }}</p>
                </div>

                <script>
                    window.onload = function() {
                        setTimeout(() => {
                            window.print();
                            window.close();
                        }, 200);
                    };
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    }
</script>
@endsection

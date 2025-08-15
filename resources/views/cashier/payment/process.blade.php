@extends('layouts.main')

@section('tab_title', 'Payments')
@section('vpacademic_sidebar')
@include('vp_academic.vpacademic_sidebar')
@endsection

@section('content')
<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        @include('layouts.topbar')

        <div class="container-fluid">
            @include('layouts.success-message')


            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Manage Student Billings</h1>

                <!-- New Payment Button -->
                <button class="btn btn-primary" data-toggle="modal" data-target="#newPaymentModal">
                    New Payment
                </button>
            </div>

            @php
            use Illuminate\Support\Str;
            @endphp <!-- Display Billings in Table -->


            <div class="row justify-content-center mt-4">
                <div class="col-md-12">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" id="paymentTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="completed-tab" data-bs-toggle="tab" href="#payment" role="tab">Completed</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="pending-tab" data-bs-toggle="tab" href="#pending" role="tab">Pending</a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body tab-content" id="paymentTabsContent">
                        <div class="tab-pane fade show active" id="payment" role="tabpanel">
                            <div class="table-responsive">
                                <input type="hidden" value="{{ optional($payments->first())->semester }}" id="semester-hidden">
                                <table class="table table-bordered" id="paymentsTable">
                                    <thead>
                                        <tr>
                                            <th>Student ID</th>
                                            <th>Student Name</th>
                                            <th>Amount</th>
                                            <th>Payment Date</th>
                                            <th>Remarks</th>
                                            <th>OR Number</th>
                                            <th>Payment Period</th>
                                            <th>Action</th> <!-- New column -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($payments->where('status', '==', 'completed') as $payment)

                                        <tr>
                                            <td style="text-align: center">{{ $payment->student_id }} </td>
                                            <td>{{ $payment->full_name ?? 'No student found' }}</td>
                                            <td>{{ number_format($payment->amount, 2) }}</td>
                                            <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('F d, Y h:i A') }}
                                            </td>
                                            <td>{{ $payment->remarks }}</td>
                                            <td>{{ $payment->or_number }}</td>
                                            <td>{{ $payment->grading_period }}</td>
                                            <td>
                                                <button class="btn btn-sm btn-primary reprint-btn"
                                                    data-student-number="{{ $payment->student_id }}"
                                                    data-name="{{ $payment->student->full_name ?? 'No student found' }}"
                                                    data-amount="{{ $payment->amount }}"
                                                    data-remarks="{{ $payment->remarks }}"
                                                    data-date="{{ \Carbon\Carbon::parse($payment->payment_date)->format('F d, Y') }}"
                                                    data-school-year="{{ $payment->school_year }}"
                                                    data-semester="{{ $payment->semester }}"
                                                    data-program="{{ $payment->program }}"
                                                    data-balance="{{ $payment->remaining_balance ?? 0 }}"
                                                    data-period="{{ $payment->grading_period ?? '' }}">
                                                    Reprint
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pending" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="pendingTable">
                                    <thead>
                                        <tr>
                                            <th>Student ID</th>
                                            <th>Student Name</th>
                                            <th>Amount</th>
                                            <th>Payment Date</th>
                                            <th>Payment Period</th>
                                            <th>Status</th>
                                            <th>Action</th> <!-- New column -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($onlinePayments as $payment)
                                        <tr>
                                            <td style="text-align: center">{{ $payment->student_id }}</td>
                                            <td>{{ $payment->full_name ?? 'No student found' }}</td>
                                            <td>{{ number_format($payment->amount, 2) }}</td>
                                            <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('F d, Y h:i A') }}
                                            </td>
                                            <td>{{ $payment->grading_period }}</td>
                                            <td>{{ $payment->status}} </td>
                                            <td>
                                                <button class="btn btn-primary"
                                                    @if($payment->status === 'pending') disabled @endif
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#updatePaymentModal"
                                                    data-id="{{ $payment->id }}">
                                                    Update
                                                </button>

                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Payment Modal -->
            <div class="modal fade" id="updatePaymentModal" tabindex="-1" aria-labelledby="updatePaymentModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form method="POST" action="{{ route('payment.college.markAsCompleted') }}">
                        @csrf
                        <input type="hidden" name="payment_id" id="modal_payment_id">
                        <div class="modal-content shadow-lg rounded-3">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title fw-bold" id="updatePaymentModalLabel">Update Payment</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body px-4 py-3">
                                <div class="mb-3">
                                    <label for="or_number" class="form-label">OR Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="or_number" id="or_number" required>
                                </div>
                                <div class="mb-3">
                                    <label for="remarks" class="form-label">Remarks</label>
                                    <textarea class="form-control" name="remarks" id="remarks" rows="3" placeholder="Optional remarks..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Mark as Completed</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <script>
                document.querySelectorAll('[data-bs-toggle="modal"]').forEach(button => {
                    button.addEventListener('click', function() {
                        const paymentId = this.getAttribute('data-id');
                        document.getElementById('modal_payment_id').value = paymentId;
                        console.log('Selected Payment ID:', paymentId);
                    });
                });
            </script>


            <div class="modal fade" id="newPaymentModal" tabindex="-1" aria-labelledby="newPaymentModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form id="paymentForm">
                        @csrf
                        <div class="modal-content shadow-lg rounded-3">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title fw-bold" id="newPaymentModalLabel">New Payment Entry</h5>
                            </div>
                            <div class="modal-body px-4 py-3">
                                <input type="hidden" id="schoolYearInput" name="school_year">
                                <input type="hidden" id="semesterInput" name="semester">
                                <input type="text" name="payment_type" value="1" hidden>
                                <!-- Student Seasrch Section -->
                                <div class="border rounded p-3 mb-4">
                                    <h6 class="text-primary fw-semibold mb-3">Student Details</h6>
                                    <div class="mb-3 position-relative">
                                        <label for="searchStudent" class="form-label">Search Student</label>
                                        <input type="text" style="display: none;" id="program">
                                        <input type="text" class="form-control" id="searchStudent" name="student_id"
                                            placeholder="Search by Student ID or Name">
                                        <ul id="searchSuggestions" class="list-group position-absolute w-100 mt-1"
                                            style="z-index: 1050;"></ul>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="studentName" class="form-label">Student Name</label>
                                            <input type="text" class="form-control" id="studentName" readonly required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="balanceDue" class="form-label">Balance Due</label>
                                            <div class="input-group">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" class="form-control" id="balanceDue" readonly required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Info Section -->
                                <div class="border rounded p-3 mb-4">
                                    <h6 class="text-success fw-semibold mb-3">Payment Details</h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="amount" class="form-label">Amount</label>
                                            <div class="input-group">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" class="form-control" id="amount" name="payment_amount" step="0.01" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="gradingPeriod" class="form-label">Grading Period</label>
                                            <select class="form-select" id="grading_period" name="grading_period" required>
                                                <option value="">Select Grading Period</option>
                                                <option value="prelims">Prelims</option>
                                                <option value="midterms">Midterms</option>
                                                <option value="prefinals">Pre-finals</option>
                                                <option value="finals">Finals</option>
                                            </select>
                                        </div>
                                        <div class="">
                                            <span class="me-3">Mode of Payment</span>
                                            <div class="col-md-6 d-flex align-items-center">
                                                <div class="form-check me-3">
                                                    <input class="form-check-input" type="radio" id="cash" name="payment_method" value="CASH">
                                                    <label class="form-check-label" for="cash">Cash</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" id="online" name="payment_method" value="ONLINE">
                                                    <label class="form-check-label" for="online">Online</label>
                                                </div>
                                            </div>
                                            <input type="text" name="ref_number" class="form-control mt-2 @error('ref_number') is-invalid @enderror"
                                                id="refNumber" placeholder="Reference Number (optional)" disabled>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <label for="remarks" class="form-label">Remarks</label>
                                        <textarea class="form-control" id="remarks" name="remarks" rows="2" placeholder="Add any notes..."></textarea>
                                    </div>
                                    <div class="mt-3">
                                        <label for="orNumber" class="form-label">OR Number</label>
                                        <input type="text" class="form-control @error('or_number') is-invalid @enderror"
                                            id="orNumber" name="or_number" placeholder="Enter OR Number" required>
                                        @error('or_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer bg-light">
                                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Submit Payment</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <script>
                document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
                    radio.addEventListener('change', function() {
                        const refNumberInput = document.getElementById('refNumber');
                        const orNumberInput = document.getElementById('orNumber');
                        const remarksInput = document.getElementById('remarks');
                        if (this.value === 'ONLINE') {
                            refNumberInput.disabled = false;
                            refNumberInput.required = true;
                            orNumberInput.disabled = true;
                            orNumberInput.required = false;
                            remarksInput.disabled = true;
                            remarksInput.required = false;
                        } else {
                            refNumberInput.disabled = true;
                            refNumberInput.required = false;
                            refNumberInput.value = '';
                            orNumberInput.disabled = false;
                            orNumberInput.required = true;
                            remarksInput.disabled = false;
                            remarksInput.required = true;
                        }
                    });
                });
            </script>


            <div id="printableReceipt" style="display: none;">
                <div
                    style="width: 100%; font-family: Arial, sans-serif; text-align: left; position: relative; font-size: larger; line-height: 1.8;">
                    <div style="text-align: left; font-size: 20px; margin-bottom: 50px;">
                        <span id="receiptDate"></span>
                    </div>
                    <div style="text-align: left; font-size: 22px; font-weight: bold; margin-bottom: 50px;">
                        <span id="receiptStudentName"></span>
                    </div>
                    <div style="text-align: left; font-size: 20px; margin-bottom: 20px;">
                        School Year: <span id="receiptSchoolYear"></span>
                    </div>
                    <div style="text-align: left; font-size: 20px; margin-bottom: 20px;">
                        Semester: <span id="receiptSemester"></span>
                    </div>
                    <div style="text-align: left; font-size: 20px; margin-bottom: 50px;">
                        <span id="receiptAmountWords"></span>
                    </div>
                    <div style="text-align: left; font-size: 20px; margin-bottom: 50px;">
                        <span id="receiptAmount"></span>
                    </div>
                    <div style="text-align: left; font-size: 20px; margin-bottom: 50px;">
                        <span id="receiptRemarks"></span>
                    </div>
                    <!-- Add this new div for remaining balance -->
                    <div style="text-align: left; font-size: 20px; margin-bottom: 50px;">
                        Remaining Balance: <span id="receiptBalanceDue"></span>
                    </div>
                </div>
            </div>
            <!-- <iframe id="pdfFrame" src="{{ url('print-receipt?name=John&amount=1000') }}" style="display:none;" onload="this.contentWindow.print();"></iframe> -->


            <script>
                document.querySelectorAll('.reprint-btn').forEach(btn => {

                    btn.addEventListener('click', () => {
                        reprintReceipt({
                            program: btn.dataset.program,
                            student_number: btn.dataset.studentNumber,
                            name: btn.dataset.name,
                            amount: parseFloat(btn.dataset.amount),
                            remarks: btn.dataset.remarks,
                            date: btn.dataset.date,
                            schoolYear: btn.dataset.schoolYear,
                            semester: btn.dataset.semester,
                            balance: parseFloat(btn.dataset.balance),
                            period: btn.dataset.period,
                        });
                    });
                });

                function handlePrintAndSubmit() {
                    // event.preventDefault();
                    const payment_mehthod = document.querySelector('input[name="payment_method"]:checked').value;

                    if (payment_mehthod === "ONLINE") {
                        // event.target.submit();
                        return false;
                    }
                    // Get form values
                    const studentName = document.getElementById('studentName').value.trim();
                    const amount = parseFloat(document.getElementById('amount').value);
                    const balanceDue = parseFloat(document.getElementById('balanceDue').value);
                    const orNumber = document.getElementById('orNumber').value.trim();

                    // Clear any existing error messages
                    const existingError = document.getElementById('js-error-alert');
                    if (existingError) existingError.remove();

                    // Basic validations
                    if (studentName === "") {
                        showErrorMessage('Student name cannot be blank.');
                        return false;
                    }

                    if (isNaN(amount) || amount <= 0) {
                        showErrorMessage('The payment amount must be greater than 0.');
                        return false;
                    }

                    if (amount > balanceDue) {
                        showErrorMessage('The payment amount cannot be greater than the current balance due.');
                        return false;
                    }

                    if (orNumber === "") {
                        showErrorMessage('OR Number cannot be blank.');
                        return false;
                    }


                    printReceipt();
                    return true;

                }

                function showErrorMessage(message) {
                    const existing = document.getElementById('js-error-alert');
                    if (existing) existing.remove();

                    const alert = document.createElement('div');
                    alert.className = 'popup-alert fadeDownIn shadow rounded-lg p-4';
                    alert.id = 'js-error-alert';
                    alert.style.backgroundColor = '#dc3545';
                    alert.style.color = '#fff';
                    alert.innerHTML = `
        <div class="d-flex justify-content-between align-items-center">
            <span class="fw-semibold fs-6">
                ${message}
                <i class="fas fa-exclamation-circle ms-1"></i>
            </span>
        </div>
    `;
                    document.body.appendChild(alert);

                    setTimeout(() => {
                        alert.classList.remove('fadeDownIn');
                        alert.classList.add('fadeOut');
                        setTimeout(() => alert.remove(), 400);
                    }, 3000);
                }

                async function printReceipt() {
                    function getDateInWords(date) {
                        const months = [
                            "January", "February", "March", "April", "May", "June",
                            "July", "August", "September", "October", "November", "December"
                        ];
                        const day = date.getDate();
                        const month = months[date.getMonth()];
                        const year = date.getFullYear();
                        return `${month} ${day}, ${year}`;
                    }

                    const currentDate = new Date();

                    const nameParts = document.getElementById('studentName').value.trim().split(' ');
                    let formattedName = document.getElementById('studentName').value;
                    if (nameParts.length >= 3) {
                        const lastName = nameParts.pop();
                        const firstName = nameParts.shift();
                        const middleInitial = nameParts.length > 0 ? nameParts[0].charAt(0).toUpperCase() + '.' : '';
                        formattedName = `${lastName.toUpperCase()}, ${firstName.toUpperCase()} ${middleInitial}`;
                    }

                    const amount = parseFloat(document.getElementById('amount').value);
                    const balanceDue = parseFloat(document.getElementById('balanceDue').value);
                    const remainingBalance = balanceDue - amount;
                    const remarks = document.getElementById('grading_period').value;
                    const amountWords = convertAmountToWords(amount).toUpperCase() + ' PESOS ONLY';

                    function formatSemester(sem) {
                        sem = sem.toString().toUpperCase();
                        if (sem === '1' || sem === 'FIRST' || sem === '1ST') return '1ST';
                        if (sem === '2' || sem === 'SECOND' || sem === '2ND') return '2ND';
                        if (sem === '3' || sem === 'THIRD' || sem === '3RD') return '3RD';
                        return sem;
                    }

                    const rawSchoolYear = document.getElementById('schoolYearInput')?.value || "N/A";
                    const rawSemester = document.getElementById('semesterInput')?.value || "N/A";
                    const formattedSemester = formatSemester(rawSemester);
                    const semester = document.getElementById('semester-hidden').value;
                    const formattedSemesterAndSY = `${semester}${rawSchoolYear}`;
                    const searchInput = document.getElementById('searchStudent').value;
                    const period = document.getElementById('grading_period').value;
                    const program = document.getElementById('program').value;
                    // const gradingPeriod = document.getElementById('gradingPeriod').value;

                    const cashier = @json(auth()->user()->name);
                    await createCustomPDF({
                        program:program,
                        student_number: searchInput,
                        name: formattedName,
                        amount: amount,
                        remarks: remarks ?? '',
                        date: getDateInWords(currentDate),
                        schoolYear: formattedSemesterAndSY,
                        balance: remainingBalance,
                        period: period
                    });

                }
                async function createCustomPDF(data) {
                    const {
                        jsPDF
                    } = window.jspdf;
                    const cashier = @json(auth()->user()->name);
                    const inToPt = (inch) => inch * 72;
                    const leftOffset = inToPt(0);
                    const pdfWidth = inToPt(6.5);
                    const pdfHeight = inToPt(8.8);
                    const semester = document.getElementById('semester-hidden').value;
                    let formatedProgram = '';
                    const LEFT_INDENT = 15;
                    const pdf = new jsPDF({
                        unit: 'pt',
                        format: [pdfWidth, pdfHeight]
                    });

                    const {
                            program = '',
                            student_number = '',
                            name = '',
                            amount = 0,
                            remarks = '',
                            date = '',
                            schoolYear = '',
                            balance = 0,
                            period,
                    } = data;
                    if (program.includes('Bachelor of Science')) {
                        formatedProgram = program.replace('Bachelor of Science in', "BS ");
                    } else if (program.includes('Bachelor of Secondary Education')) {
                        formatedProgram = program.replace('Bachelor of Secondary Education major in', "BSE ");
                    } else if (program.includes('Bachelor of Elementary Education')) {
                        formatedProgram = program.replace('Bachelor of Elementary Education major in', "BEE ");
                    } else {
                        formatedProgram = program;
                    }
                    console.log(schoolYear);
                    const formattedSemesterAndSY = `${schoolYear.replace("er", "er\nSY ")}`;

                    pdf.setFontSize(10);
                    pdf.text(String(student_number), inToPt(2.2), 80);


                    pdf.text(String(date), LEFT_INDENT, 85);


                    pdf.setFontSize(10);
                    pdf.setFont("helvetica", "bold");
                    pdf.text(String(name).toLocaleUpperCase(), LEFT_INDENT + 10, 105);

                    pdf.setFontSize(10);
                    pdf.setFont("helvetica", "normal");
                    pdf.text(String(formatedProgram).toLocaleUpperCase(), LEFT_INDENT + 10, 120);

                    pdf.setFontSize(10);
                    pdf.text(String(convertAmountToWords(amount) + ' PESOS ONLY').toUpperCase(), LEFT_INDENT, 155);

                    pdf.setFontSize(12);
                    pdf.text('PHP ' + String(amount.toFixed(2)), LEFT_INDENT + 10, 180);

                    pdf.setFontSize(10);
                    pdf.text(String(period).toUpperCase(), LEFT_INDENT + 10, 340);
                    pdf.setFontSize(10)
                    // pdf.text(String(semester), 0, 340);
                    pdf.text(String(`${formattedSemesterAndSY}`), LEFT_INDENT + 10, 350);

                    // pdf.setTextColor(0, 0, 0);
                    //  pdf.setFontSize(12);
                    // pdf.text(String("Initial Payment"), pdfWidth - 170, pdfHeight - 120);
                    pdf.setFontSize(10);
                    pdf.text('PHP ' + String(balance.toFixed(2)), inToPt(2.0), 360);
                    pdf.setFontSize(10);
                    pdf.text(String(cashier).toLocaleLowerCase(), inToPt(2.0), 400);



                    const blobURL = pdf.output('bloburl');


                    const iframe = document.createElement('iframe');
                    iframe.style.display = 'none';
                    iframe.src = blobURL;

                    document.body.appendChild(iframe);

                    iframe.onload = function() {
                        iframe.contentWindow.focus();
                        iframe.contentWindow.print();
                    };
                }

                async function reprintReceipt(data) {

                    await createCustomPDF(data);

                }


                function convertAmountToWords(amount) {
                    const ones = ["", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine"];
                    const teens = ["Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eighteen",
                        "Nineteen"
                    ];
                    const tens = ["", "", "Twenty", "Thirty", "Forty", "Fifty", "Sixty", "Seventy", "Eighty", "Ninety"];

                    function numberToWords(num) {
                        let word = "";
                        if (num >= 100000) {
                            word += ones[Math.floor(num / 100000)] + " Hundred ";
                            num %= 100000;
                        }

                        if (num >= 20000) {
                            word += tens[Math.floor(num / 10000)] + " ";
                            num %= 10000;
                        } else if (num >= 10000) {
                            word += teens[Math.floor((num % 10000) / 1000)] + " Thousand ";
                            num %= 1000;
                        }

                        if (num >= 1000) {
                            word += ones[Math.floor(num / 1000)] + " Thousand ";
                            num %= 1000;
                        }

                        if (num >= 100) {
                            word += ones[Math.floor(num / 100)] + " Hundred ";
                            num %= 100;
                        }

                        if (num >= 20) {
                            word += tens[Math.floor(num / 10)] + " ";
                            num %= 10;
                        } else if (num >= 10) {
                            word += teens[num - 10] + " ";
                            num = 0;
                        }

                        if (num > 0) {
                            word += ones[num] + " ";
                        }

                        return word.trim();
                    }

                    let num = Math.floor(amount);
                    let cents = Math.round((amount - num) * 100);

                    let words = numberToWords(num);
                    if (cents > 0) {
                        words += ` and ${cents} Centavos`;
                    }

                    return words || "Zero";
                }
            </script>



            <style>
                #printableReceipt {
                    font-size: 24px !important;
                }

                #printableReceipt h3 {
                    text-align: center;
                    margin-bottom: 30px;
                    font-size: 28px !important;
                    font-weight: bold;
                }

                #printableReceipt p {
                    margin: 10px 0;
                    font-size: 24px !important;
                    line-height: 1.5;
                }

                #printableReceipt div {
                    font-size: 24px !important;
                    margin-bottom: 25px !important;
                }

                #receiptDate,
                #receiptStudentName,
                #receiptSchoolYear,
                #receiptRemarks,
                #receiptAmountWords,
                #receiptAmount {
                    font-size: 24px !important;
                }

                #receiptStudentName {
                    font-size: 26px !important;
                    font-weight: bold;
                }
            </style>



            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const searchInput = document.getElementById('searchStudent');
                    const suggestionsList = document.getElementById('searchSuggestions');
                    const studentNameInput = document.getElementById('studentName');
                    const balanceDueInput = document.getElementById('balanceDue');

                    // Hidden inputs
                    const schoolYearInput = document.getElementById('schoolYearInput');
                    const semesterInput = document.getElementById('semesterInput');
                    const program = document.getElementById('program');

                    searchInput.addEventListener('input', function() {
                        const query = this.value;

                        if (query.length >= 2) {
                            fetch(`/api/search-students?query=${query}`)
                                .then(response => response.json())
                                .then(data => {
                                    suggestionsList.innerHTML = '';
                                    data.forEach(student => {
                                        const suggestion = document.createElement('li');
                                        suggestion.className = 'list-group-item list-group-item-action';
                                        suggestion.innerHTML =
                                            `${student.student_id} - ${student.full_name} ` +
                                            `<span class="badge ${student.balance_due > 0 ? 'bg-danger' : 'bg-success'}">` +
                                            `${student.balance_due > 0 ? `₱${student.balance_due}` : 'No billing found'}` +
                                            `</span>`;

                                        suggestion.addEventListener('click', function() {
                                            // Set visible fields
                                            program.value = student.course;
                                            studentNameInput.value = student.full_name;
                                            balanceDueInput.value = student.balance_due;
                                            searchInput.value = student.student_id;
                                            suggestionsList.innerHTML = '';
                                            // Set hidden inputs directly from data
                                            schoolYearInput.value = student.school_year;
                                            semesterInput.value = student.semester;

                                            // Fetch semester and school_year
                                            fetch(`/get-semester-year/${student.student_id}`)
                                                .then(response => response.json())
                                                .then(info => {
                                                    if (!info.error) {
                                                        schoolYearInput.value = info
                                                            .school_year;
                                                        semesterInput.value = info.semester;
                                                    } else {
                                                        schoolYearInput.value = '';
                                                        semesterInput.value = '';
                                                        console.error(info.error);
                                                    }
                                                })
                                                .catch(error => {
                                                    console.error('Fetch error:', error);
                                                });
                                        });
                                        suggestionsList.appendChild(suggestion);
                                    });
                                });
                        } else {
                            suggestionsList.innerHTML = '';
                        }
                    });

                    // Hide suggestions when clicking outside
                    document.addEventListener('click', function(event) {
                        if (!suggestionsList.contains(event.target) && event.target !== searchInput) {
                            suggestionsList.innerHTML = '';
                        }
                    });
                });
            </script>

            <script>
                document.getElementById('paymentForm').addEventListener('submit', function(event) {
                    event.preventDefault();

                    const form = event.target;

                    const data = {
                        _token: '{{ csrf_token() }}',
                        school_year: form.school_year.value,
                        semester: form.semester.value,
                        payment_type: form.payment_type.value,
                        student_id: form.student_id.value,
                        payment_amount: form.payment_amount.value,
                        grading_period: form.grading_period.value,
                        payment_method: form.payment_method.value,
                        ref_number: form.ref_number.value,
                        remarks: form.remarks.value,
                        or_number: form.or_number.value,
                    };


                    // if (!data.student_id || !data.payment_amount || !data.payment_method || !data.or_number) {
                    //     alert('Please complete all required fields.');
                    //     return;
                    // }


                    $.ajax({
                        url: "{{ route('payment.store') }}",
                        method: "POST",
                        data: data,
                        success: function(response) {
                            $('#ajax-success').removeClass('d-none').html('Payment successfully saved.');
                            handlePrintAndSubmit();
                            form.reset();
                        },
                        error: function(xhr) {
                            console.error(xhr);
                            alert('Failed to save payment. Please check the fields and try again.');
                        }
                    });
                });
            </script>
        </div>

    </div>
    <!-- End Page Content -->

    @include('layouts.footer')

</div>
<div id="js-error-alert-container"></div>

<!-- End of Content Wrapper -->
@endsection

@section('scripts')
<script src="{{ asset('js/datatables.js') }}"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#paymentsTable').DataTable({
            responsive: true,
            pageLength: 10
        });
        $('#pendingTable').DataTable({
            responsive: true,
            pageLength: 10
        });
    });
</script>


@endsection
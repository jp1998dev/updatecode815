<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8" />

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <link rel="stylesheet" href="{{ asset('ledger/base.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('ledger/fancy.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('ledger/main.css') }}" />

    <title></title>
</head>

<body>
    <div id="sidebar">
        <div id="outline">
        </div>
    </div>
    @php
    // If there's more than one billing record, you might want to sum or pick one.
    $billing = $billings['first'] ?? null;
    @endphp
    @php
    $studentId = request('student_id', 'N/A');
    $studentName = request('student_name', 'N/A');
    $courseAndYear = request('course_and_year', 'N/A');
    $scholarship = request('scholarship', 'None');
    @endphp
    <div id="page-container">
        <div id="pf1" class="pf w0 h0" data-page-no="1">
            <div class="pc pc1 w0 h0"><img class="bi x0 y0 w1 h1" alt="" src="{{ asset('ledger/bg1.png') }}" />
                <div class="t m0 x0 h2 y1 ff1 fs0 fc0 sc0 ls0 ws0">{{ \Carbon\Carbon::parse($date_now)->format('n/j/Y') }}<span class="_ _0"> </span>{{ now()->format('g:i A') }}</div>
                <div class="c x0 y2 w2 h3">
                    <div class="t m0 x1 h4 y3 ff2 fs0 fc0 sc0 ls0 ws0">INFOTECH DEVELOPMENT SYSTEMS COLLEGES, INC</div>
                </div>
                <div class="c x0 y4 w2 h5">
                    <div class="t m0 x2 h6 y5 ff3 fs1 fc0 sc0 ls0 ws0">Natera St., Dunao, Ligao City</div>
                </div>
                <div class="c x3 y6 w3 h7">
                    <div class="t m0 x4 h8 y7 ff4 fs2 fc0 sc0 ls0 ws0">FAAO Form No.: _____</div>
                </div>
                <div class="c x0 y8 w2 h9">
                    <div class="t m0 x5 ha y9 ff5 fs3 fc0 sc0 ls0 ws0">FINANCE AND ACCOUNTING OFFICE</div>
                </div>
                <div class="c x0 ya w2 hb">
                    <div class="t m0 x6 h6 yb ff6 fs1 fc0 sc0 ls0 ws0">Tel. No.: (052) 201-2151 Mobile No.: 09175023282
                    </div>
                </div>
                <div class="c x0 yc w2 hc">
                    <div class="t m0 x7 hd yd ff7 fs4 fc1 sc0 ls0 ws0">S T A T E M E N T O F A C C O U N T</div>
                </div>
                <div class="c x0 ye w4 he">
                    <div class="t m0 x8 h2 yf ff1 fs0 fc0 sc0 ls0 ws0">Student Number:</div>
                </div>
                <div class="c x9 ye w5 he">
                    <div class="t m0 x8 h4 y10 ff2 fs0 fc0 sc0 ls0 ws0">{{ $student->student_id }}</div>
                </div>
                <div class="c xa ye w6 he">
                    <div class="t m0 xb hf y11 ff1 fs5 fc0 sc0 ls0 ws0">SOA Date:</div>
                </div>
                <div class="c x3 ye w3 he">
                    <div class="t m0 x8 h6 y12 ff2 fs1 fc0 sc0 ls0 ws0">{{ \Carbon\Carbon::parse($date_now)->format('n/j/Y') }}</div>
                </div>
                <div class="c x0 y13 w4 h10">
                    <div class="t m0 x8 hf y14 ff1 fs5 fc0 sc0 ls0 ws0">Student Name:</div>
                </div>
                <div class="c x9 y13 w7 h10">
                    <div class="t m0 x8 h4 y15 ff2 fs0 fc0 sc0 ls0 ws0">{{$student->first_name }} {{ $student->middle_name }} {{ $student->last_name}}</div>
                </div>
                <div class="c xa y13 w6 h10">
                    <div class="t m0 xc h2 y16 ff1 fs0 fc0 sc0 ls0 ws0">Course &amp; Yr:</div>
                </div>
                <div class="c x3 y13 w3 h10">
                    <div class="t m0 x8 h4 y15 ff2 fs0 fc0 sc0 ls0 ws0">{{ $courseAndYear }}</div>
                </div>
                <div class="c x0 y17 w8 h5">
                    <div class="t m0 x8 h2 y18 ff1 fs0 fc0 sc0 ls0 ws0">Term:</div>
                </div>
                <div class="c x9 y17 w7 h5">
                    <div class="t m0 x8 h6 y19 ff4 fs1 fc0 sc0 ls0 ws0">{{ $active_semester }}, S.Y. {{ $active_school_year }}</div>
                </div>
                <div class="c xa y17 w6 h5">
                    <div class="t m0 xc h2 y18 ff1 fs0 fc0 sc0 ls0 ws0">Scholarship: </div>
                </div>
                <div class="c xa y18 w6 h5">
                    <div class="t m0 xc h2 y18 ff1 fs0 fc0 sc0 ls0 ws0">{{ $scholarship }}</div>
                </div>
                <div class="c xa y1a w6 h9">
                    <div class="t m0 x8 h11 y1b ff8 fs0 fc0 sc0 ls0 ws0">LESS: PAYMENTS</div>
                </div>
                <div class="c x0 y1c w9 h12">
                    <div class="t m0 x9 h13 y1d ff9 fs5 fc0 sc0 ls0 ws0">ASSESSMENT</div>
                </div>
                <div class="c xa y1c w6 h12">
                    <div class="t m0 xd h11 y1e ff8 fs0 fc0 sc0 ls0 ws0">O.R. NUMBER</div>
                </div>
                <div class="c x3 y1c wa h12">
                    <div class="t m0 xe h11 y1e ff8 fs0 fc0 sc0 ls0 ws0">DATE</div>
                </div>
                <div class="c xf y1c wb h12">
                    <div class="t m0 x10 h11 y1e ff8 fs0 fc0 sc0 ls0 ws0">AMOUNT</div>
                </div>
                <div class="c x0 y1f wc he">
                    <div class="t m0 x8 h14 y20 ff9 fs0 fc0 sc0 ls0 ws0">TUITION FEE</div>
                </div>
                <div class="c x11 y1f wd he">
                    <div class="t m0 x0 hf y21 ff1 fs5 fc0 sc0 ls0 ws0">{{$billing ? number_format($billing->tuition_fee, 2) : '0.00'}}</div>
                </div>
                <div class="c x12 y1f w8 he">
                    <div class="t m0 x8 h15 y22 ff9 fs2 fc0 sc0 ls0 ws0">Total Units:</div>
                </div>
                <div class="c x13 y1f w8 he">
                    <div class="t m0 x14 h13 y21 ff9 fs5 fc0 sc0 ls0 ws0">{{$total_units['first']}}</div>
                </div>

                @if($prelims)
                <div class="c xa y1f w6 he">
                    <div class="t m0 x15 h16 y20 ffa fs0 fc0 sc0 ls0 ws0">{{$prelims?->or_number ?? ''}}</div>
                </div>
                <div class="c x3 y1f wa he">
                    <div class="t m0 x0 h2 y20 ff1 fs0 fc0 sc0 ls0 ws0">{{\Carbon\Carbon::parse($prelims?->payment_date)->format('n/j/Y') ?? '' }} </div>
                </div>
                <div class="c xf y1f wb he">
                    <div class="t m0 x16 h2 y20 ff1 fs0 fc0 sc0 ls0 ws0">{{ number_format($prelims?->amount, 2) ?? ''}}</div>
                </div>
                @endif
                @if($midterms)
                <div class="c xa y1f w6 he" style="transform: translate(0px,13px);">
                    <div class="t m0 x15 h16 y20 ffa fs0 fc0 sc0 ls0 ws0">{{$midterms->or_number ?? ''}}</div>
                </div>
                <div class="c x3 y1f wa he" style="transform: translate(0px,13px);">
                    <div class="t m0 x0 h2 y20 ff1 fs0 fc0 sc0 ls0 ws0">{{ \Carbon\Carbon::parse($midterms?->payment_date)->format('n/j/Y') ?? '' }} </div>
                </div>
                <div class="c xf y1f wb he" style="transform: translate(0px,13px);">
                    <div class="t m0 x16 h2 y20 ff1 fs0 fc0 sc0 ls0 ws0">{{ number_format($midterms?->amount, 2) ?? ''}}</div>
                </div>
                @endif
                @if($pre_finals)
                <div class="c xa y1f w6 he" style="transform: translate(0px,26px);">
                    <div class="t m0 x15 h16 y20 ffa fs0 fc0 sc0 ls0 ws0">{{$pre_finals?->or_number ?? ''}}</div>
                </div>
                <div class="c x3 y1f wa he" style="transform: translate(0px,26px);">
                    <div class="t m0 x0 h2 y20 ff1 fs0 fc0 sc0 ls0 ws0">{{ \Carbon\Carbon::parse($pre_finals?->payment_date)->format('n/j/Y') ?? '' }} </div>
                </div>
                <div class="c xf y1f wb he" style="transform: translate(0px,26px);">
                    <div class="t m0 x16 h2 y20 ff1 fs0 fc0 sc0 ls0 ws0">{{ number_format($pre_finals?->amount, 2) ?? ''}}</div>
                </div>
                @endif
                @if($finals)
                <div class="c xa y1f w6 he" style="transform: translate(0px,39px);">
                    <div class="t m0 x15 h16 y20 ffa fs0 fc0 sc0 ls0 ws0">{{ $finals?->or_number ?? ''}}</div>
                </div>
                <div class="c x3 y1f wa he" style="transform: translate(0px,39px);">
                    <div class="t m0 x0 h2 y20 ff1 fs0 fc0 sc0 ls0 ws0">{{ \Carbon\Carbon::parse($finals?->payment_date)->format('n/j/Y') ?? '' }} </div>
                </div>
                <div class="c xf y1f wb he" style="transform: translate(0px,39px);">
                    <div class="t m0 x16 h2 y20 ff1 fs0 fc0 sc0 ls0 ws0">{{number_format($finals?->amount, 2) ?? ''}}</div>
                </div>
                @endif

                <div class="c x0 y23 wc h3">
                    <div class="t m0 x8 h14 y24 ff9 fs0 fc0 sc0 ls0 ws0">MISC. FEE</div>
                </div>
                <div class="c x11 y23 wd h3">
                    <div class="t m0 x17 h2 y24 ff1 fs0 fc0 sc0 ls0 ws0">{{$billing ? number_format($billing->misc_fee, 2) : '0.00'}}</div>
                </div>
                <div class="c x12 y23 w8 h3">
                    <div class="t m0 x8 h17 y25 ff9 fs1 fc0 sc0 ls0 ws0">Discount:</div>
                </div>
                <div class="c x13 y23 w8 h3">
                    <div class="t m0 x8 h17 y25 ff9 fs1 fc0 sc0 ls0 ws0">{{$billing ? number_format($billing->discount, 2) : '0.00'}}</div>
                </div>
                <div class="c x0 y26 wc h5">
                    <div class="t m0 x8 h14 y27 ff9 fs0 fc0 sc0 ls0 ws0">OLD/BACK ACCOUNTS</div>
                </div>
                <div class="c x11 y26 wd h5">
                    <div class="t m0 x18 h2 y27 ff1 fs0 fc0 sc0 ls0 ws0">{{ $billing ? number_format($billing->old_accounts, 2) : '0.00' }}</div>
                </div>
                <div class="c x0 y28 wc h3">
                    <div class="t m0 x8 h14 y29 ff9 fs0 fc0 sc0 ls0 ws0">TOTAL ASSESSMENT</div>
                </div>
                <div class="c x11 y28 wd h3">
                    <div class="t m0 xd h14 y29 ff9 fs0 fc0 sc0 ls0 ws0">{{$billing ? number_format($billing->total_assessment, 2) : '0.00'}}</div>
                </div>
                <div class="c x12 y28 w8 h3">
                    <div class="t m0 x19 h2 y29 ff1 fs0 fc0 sc0 ls0 ws0">O.R. #</div>
                </div>
                <div class="c x13 y28 w8 h3">
                    <div class="t m0 x1a h2 y29 ff1 fs0 fc0 sc0 ls0 ws0">DATE</div>
                </div>
                <div class="c x0 y2a wc h5">
                    <div class="t m0 x8 h14 y2b ff9 fs0 fc2 sc0 ls0 ws0">LESS<span class="ff1">: <span
                                class="ffa">Initial Payment</span></span></div>
                </div>
                <div class="c x11 y2a wd h5">
                    <div class="t m0 x1b h14 y2b ff9 fs0 fc1 sc0 ls0 ws0">{{ $billing ? number_format($billing->initial_payment, 2) : '0.00' }}
                        </td>
                    </div>
                </div>
                <div class="c x12 y2a w8 h5">
                    <div class="t m0 x19 h2 y2b ff1 fs0 fc0 sc0 ls0 ws0">{{$initialPayment ? $initialPayment?->or_number: ''}}</div>
                </div>
                <div class="c x13 y2a w8 h5">
                    <div class="t m0 x8 h18 y2c ff1 fs2 fc0 sc0 ls0 ws0"> {{$initialPayment ?  \Carbon\Carbon::parse($initialPayment?->payment_date)->format('M d, Y') : 'N/A' }}</div>
                </div>
                @php
                $totalPayments =
                ($prelims->amount ?? 0) +
                ($midterms->amount ?? 0) +
                ($pre_finals->amount ?? 0) +
                ($finals->amount ?? 0);
                @endphp

                <div class="c xa y2a w6 h5">
                    <div class="t m0 x8 h14 y2b ff9 fs0 fc0 sc0 ls0 ws0">TOTAL PAYMENTS</div>
                </div>
                <div class="c xf y2a wb h5">
                    <div class="t m0 x16 h14 y2b ff9 fs0 fc0 sc0 ls0 ws0">{{ number_format($totalPayments, 2) ?? ''}}</div>
                </div>
                <div class="c x0 y2d wc h12">
                    <div class="t m0 x8 h2 y2e ff1 fs0 fc0 sc0 ls0 ws0">Balance Due:</div>
                </div>
                <div class="c x11 y2d wd h12">
                    <div class="t m0 x0 h13 y2f ff9 fs5 fc0 sc0 ls0 ws0"> {{ $billing ? number_format($billing->balance_due, 2) : '0.00' }}</div>
                </div>
                <div class="c x0 y30 w9 he">
                    <div class="t m0 x1c h19 y31 ffb fs5 fc3 sc0 ls0 ws0">Reminder: KINDLY SETTLE YOUR ACCOUNT</div>
                </div>
                <div class="c xa y30 w6 he">
                    <div class="t m0 x8 h11 y32 ff8 fs0 fc0 sc0 ls0 ws0">TOTAL AMOUNT DUE</div>
                </div>
                <div class="c xf y30 wb he">
                    <div class="t m0 x1d h13 y33 ff9 fs5 fc0 sc0 ls0 ws0">{{ $totalPayments && number_format($billing->balance_due, 2) ?? ''}}</div>
                </div>
                <div class="c x0 y34 w4 h3">
                    <div class="t m0 x8 h1a y35 ffc fs1 fc0 sc0 ls0 ws0">Prepared by:</div>
                </div>
                <div class="c x1e y34 we h3">
                    <div class="t m0 x8 h1a y35 ffc fs1 fc0 sc0 ls0 ws0">Noted by:</div>
                </div>
                <div class="c x1f y36 wf h3">
                    <div class="t m0 x20 h6 y37 ff2 fs1 fc0 sc0 ls0 ws0">CRIS P. RONCESVALLES</div>
                </div>
                <div class="c xa y36 w10 h3">
                    <div class="t m0 x21 h6 y37 ff2 fs1 fc0 sc0 ls0 ws0">MARY JOYCE RONCESVALLES - NARATA, MBA</div>
                </div>
                <div class="c x1f y38 wf h3">
                    <div class="t m0 x17 h6 y39 ff3 fs1 fc0 sc0 ls0 ws0">Finance Officer</div>
                </div>
                <div class="c xa y38 w10 h3">
                    <div class="t m0 x22 h6 y39 ff3 fs1 fc0 sc0 ls0 ws0">Vice - President for Finance</div>
                </div>
                <div class="c x0 y3a w2 he">
                    <div class="t m0 x23 h4 y3b ff2 fs0 fc0 sc0 ls0 ws0">Note: <span class="ff4">IF ACCOUNT WAS ALREADY PAID, PLEASE PRESENT OFFICIAL RECEIPT (OR). Thank you!</span></div>
                </div>
            </div>
            <div class="pi" data-data='{"ctm":[1.000000,0.000000,0.000000,1.000000,0.000000,0.000000]}'></div>
        </div>

    </div>
    <script>
        window.print();
        window.onafterprint = function() {
            window.close();
        }
    </script>
</body>

</html>
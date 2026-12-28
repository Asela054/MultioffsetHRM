<?php $page_stitle = 'Report on Employee Loans - Multi Offset'; ?>
@extends('layouts.app')

@section('content')

    <main>
        <div class="page-header shadow">
            <div class="container-fluid">
                @include('layouts.reports_nav_bar')
               
            </div>
        </div>

        <div class="container-fluid mt-2 p-0 p-2">
            <div class="card mb-2">
                <div class="card-body">
                    <form class="form-horizontal" id="formFilter">
                        <div class="form-row mb-1">
                            <div class="col">
                                <label class="small font-weight-bold text-dark">Company</label>
                                <select name="company" id="company" class="form-control form-control-sm" style="pointer-events: none;" readonly>
                                </select>
                            </div>
                            <div class="col">
                                <label class="small font-weight-bold text-dark">Department</label>
                                <select name="department" id="department" class="form-control form-control-sm">
                                </select>
                            </div>
                            <div class="col">
                                <label class="small font-weight-bold text-dark">Employee</label>
                                <select name="employee" id="employee" class="form-control form-control-sm">
                                </select>
                            </div>
                            <div class="col">
                                <br>
                                <button type="submit" class="btn btn-primary btn-sm filter-btn px-3" id="btn-filter"> Filter</button>
                                <button type="button" class="btn btn-danger btn-sm filter-btn px-3" id="btn-reset"> Clear</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0 p-2">
                    <div class="center-block fix-width scroll-inner">
                    <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%" id="attendreporttable">
                        <thead>
                        <tr>
                            <th>EMP ID</th>
                            <th>EPF NO</th>
                            <th>Employee Name</th>
                            <th>Department</th>
                            <th>Loan Description</th>
                            <th>Loan Amount</th>
                            <th>Installment</th>
                            <th>Paid Amount</th>
                            <th>Balance</th>
                            <th style="display:none;">ID</th>
                            <th style="display:none;">Name With Initial</th>
                            <th style="display:none;">Calling Name</th>
                        </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                    {{ csrf_field() }}
                </div>
                </div>
            </div>
        </div>

    </main>

@endsection

@section('script')

    <script>
        $(document).ready(function () {

            $('#report_menu_link').addClass('active');
            $('#report_menu_link_icon').addClass('active');
            $('#employeedetailsreport').addClass('navbtnactive');

            let company = $('#company');
            let department = $('#department');
            let employee = $('#employee');

            var companyId = '{{ session("company_id") }}';
            var companyName = '{{ session("company_name") }}';
                    
            if (companyId && companyName) {
                var option = new Option(companyName, companyId, true, true);
                company.append(option).trigger('change');
            }
            

            department.select2({
                placeholder: 'Select...',
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '{{url("department_list_sel2")}}',
                    dataType: 'json',
                    data: function(params) {
                        return {
                            term: params.term || '',
                            page: params.page || 1,
                            company: company.val()
                        }
                    },
                    cache: true
                }
            });

            employee.select2({
                placeholder: 'Select...',
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '{{url("employee_list_from_leaves_sel2")}}',
                    dataType: 'json',
                    data: function(params) {
                        return {
                            term: params.term || '',
                            page: params.page || 1
                        }
                    },
                    cache: true
                }
            });

            load_dt('');
            function load_dt(department, employee){
                $('#attendreporttable').DataTable({
                    "lengthMenu": [[10, 25, 50, 100, 500, 1000], [10, 25, 50, 100, 500, 1000]],
                    dom: 'Blfrtip',
                    buttons: [
                        {
                            extend: 'excelHtml5',
                            text: 'Excel',
                            className: 'btn btn-default btn-sm',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
                            className: 'btn btn-danger btn-sm buttons-pdf',
                            action: function (e, dt, node, config) {
                                generatePDF();
                            }
                        }
                    ],
                    processing: true,
                    serverSide: true,
                    ajax: {
                        "url": scripturl + "/loan_report_list.php",
                        "type": "POST",
                        "data": function(d) {
                            return $.extend({}, d, {
                                'department': department, 
                                'employee': employee, 
                                'company': '{{ session("company_id") }}',              
                                'company_branch': '{{ session("company_branch_id") }}'
                            });
                        }
                    },
                    columns: [
                        { data: 'emp_id' },
                        { data: 'emp_etfno' },
                        { data: 'employee_display' },
                        { data: 'dept_name' },
                        { data: 'loan_description' },
                        { data: 'loan_amount' },
                        { data: 'installment' },
                        { data: 'paid_amount' },
                        { data: 'balance' },
                        { data: 'id', name: 'id' , visible: false},
                        { data: "emp_name_with_initial", visible: false },
                        { data: "calling_name", visible: false },
                    ],
                    "bDestroy": true,
                    "order": [[ 0, "asc" ]]
                });
            }

            $('#formFilter').on('submit',function(e) {
                e.preventDefault();
                let department = $('#department').val();
                let employee = $('#employee').val();

                load_dt(department, employee);
            });

            $('#btn-reset').on('click', function(e) {
                e.preventDefault();
                
                department.val(null).trigger('change');
                employee.val(null).trigger('change');
                
                load_dt('', '');
            });
        });

        function generatePDF() {
            const { jsPDF } = window.jspdf;

            // Get current filter values for PDF header
            const department = $('#department option:selected').text().trim() || 'All';
            const employee = $('#employee option:selected').text().trim() || 'All';
            const companyName = $('#company option:selected').text().trim() || '{{ session("company_name") }}' || 'Company Name';
            const generatedBy = '{{ Auth::user()->name ?? "System User" }}';
            const currentDate = new Date().toLocaleDateString();

            // Get DataTable instance
            const table = $('#attendreporttable').DataTable();
            const tableData = table.rows({ filter: 'applied' }).data();

            // Initialize PDF in landscape mode
            const doc = new jsPDF('l', 'mm', 'a4');
            const pageWidth = doc.internal.pageSize.getWidth();
            const margin = 10;

            // Add report title
            doc.setFontSize(14);
            doc.setFont('helvetica', 'bold');
            doc.text('Outstanding Loan Report', pageWidth / 2, 18, { align: 'center' });

            // Add filter information
            doc.setFontSize(8);
            doc.setFont('helvetica', 'normal');

            let yPos = 26;
            doc.text(`Department: ${department}`, margin, yPos);
            doc.text(`Generated on: ${currentDate}`, pageWidth - margin, yPos, { align: 'right' });

            if (employee && employee !== 'All') {
                yPos += 5;
                doc.text(`Employee: ${employee}`, margin, yPos);
            }

            // Add a line separator
            yPos += 4;
            doc.setLineWidth(0.3);
            doc.line(margin, yPos, pageWidth - margin, yPos);
            yPos += 4;

            // Prepare table headers matching report.csv
            const headers = [
                [
                    { content: 'No #', rowSpan: 2, styles: { halign: 'center', valign: 'middle' } },
                    { content: 'EPF No', rowSpan: 2, styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Employee Name', rowSpan: 2, styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Loan Total', colSpan: 2, styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Total Settled Amount', colSpan: 3, styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Total Outstanding', rowSpan: 2, styles: { halign: 'center', valign: 'middle' } }
                ],
                [
                    { content: 'Loan started date', styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Total amount', styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Last Settlement date', styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Last Settlement Amount', styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Total Settled amount', styles: { halign: 'center', valign: 'middle' } }
                ]
            ];

            // Check if there's data
            if (!tableData || tableData.length === 0) {
                doc.setFontSize(9);
                doc.setTextColor(255, 0, 0);
                doc.text('No data available for the selected filters', pageWidth / 2, yPos + 20, { align: 'center' });
                doc.save('Outstanding_Loan_Report_No_Data.pdf');
                return;
            }

            const formatDate = (dateStr) => {
                if (!dateStr || dateStr === '0000-00-00') return '-';
                const parts = String(dateStr).substring(0, 10).split('-');
                if (parts.length === 3) {
                    return `${parts[2]}/${parts[1]}/${parts[0]}`;
                }
                return String(dateStr);
            };

            const parseAmount = (val) => parseFloat(String(val ?? '0').replace(/,/g, '')) || 0;
            const formatAmount = (num) => num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            const body = [];
            let rowCount = 0;
            let totalLoanAmount = 0;
            let totalSettledSum = 0;
            let totalOutstandingSum = 0;

            tableData.each(function(value) {
                const loanAmount = parseAmount(value.loan_amount);
                const lastSettlementAmount = parseAmount(value.last_settlement_amount);
                const paidAmount = parseAmount(value.paid_amount);
                const balance = parseAmount(value.balance);

                totalLoanAmount += loanAmount;
                totalSettledSum += paidAmount;
                totalOutstandingSum += balance;

                rowCount++;
                body.push([
                    rowCount,
                    value.emp_etfno || value.emp_id || '',
                    value.emp_name_with_initial || value.employee_display || '',
                    formatDate(value.loan_date),
                    formatAmount(loanAmount),
                    formatDate(value.last_settlement_date),
                    formatAmount(lastSettlementAmount),
                    formatAmount(paidAmount),
                    formatAmount(balance)
                ]);
            });

            // Generate table using autoTable
            doc.autoTable({
                startY: yPos,
                head: headers,
                body: body,
                theme: 'grid',
                styles: {
                    fontSize: 8,
                    cellPadding: 2,
                    overflow: 'linebreak',
                    valign: 'middle'
                },
                headStyles: {
                    fillColor: [41, 128, 185],
                    textColor: 255,
                    fontStyle: 'bold',
                    halign: 'center',
                    fontSize: 8,
                    cellPadding: 2.5
                },
                columnStyles: {
                    0: { cellWidth: 14, halign: 'center' },  // No #
                    1: { cellWidth: 22, halign: 'center' },  // EPF No
                    2: { cellWidth: 'auto', halign: 'left' }, // Employee Name
                    3: { cellWidth: 28, halign: 'center' },  // Loan started date
                    4: { cellWidth: 28, halign: 'right' },   // Total amount
                    5: { cellWidth: 28, halign: 'center' },  // Last Settlement date
                    6: { cellWidth: 28, halign: 'right' },   // Last Settlement Amount
                    7: { cellWidth: 28, halign: 'right' },   // Total Settled amount
                    8: { cellWidth: 28, halign: 'right' }    // Total Outstanding
                },
                bodyStyles: {
                    fontSize: 8
                },
                alternateRowStyles: {
                    fillColor: [245, 245, 245]
                },
                margin: { top: 24, left: margin, right: margin },
                pageBreak: 'auto',
                tableWidth: 'auto',
                showHead: 'everyPage',
                willDrawPage: function(data) {
                    doc.setFontSize(7);
                    doc.setFont('helvetica', 'normal');
                    doc.text(companyName, margin, 10);
                    doc.text(`Page ${data.pageNumber}`, pageWidth - margin, 10, { align: 'right' });

                    if (data.pageNumber > 1) {
                        doc.setFontSize(9);
                        doc.setFont('helvetica', 'bold');
                        doc.text('Outstanding Loan Report (Continued)', pageWidth / 2, 18, { align: 'center' });
                    }
                }
            });

            // Add summary and footer on last page
            const totalPages = doc.internal.getNumberOfPages();
            if (totalPages > 0) {
                doc.setPage(totalPages);
                const finalY = doc.lastAutoTable ? doc.lastAutoTable.finalY + 10 : 150;

                if (finalY < doc.internal.pageSize.getHeight() - 35 && rowCount > 0) {
                    doc.setFontSize(8);
                    doc.setFont('helvetica', 'bold');
                    doc.text('Report Summary:', margin, finalY);

                    doc.setFont('helvetica', 'normal');
                    doc.setFontSize(7.5);
                    doc.text(`Total Records: ${rowCount}`, margin, finalY + 6);
                    doc.text(`Total Loan Amount: ${formatAmount(totalLoanAmount)}`, margin, finalY + 11);
                    doc.text(`Total Settled Amount: ${formatAmount(totalSettledSum)}`, margin, finalY + 16);
                    doc.text(`Total Outstanding: ${formatAmount(totalOutstandingSum)}`, margin, finalY + 21);
                }

                doc.setFontSize(6.5);
                const footerY = doc.internal.pageSize.getHeight() - 10;
                if (footerY > 20) {
                    doc.text(`Generated by: ${generatedBy}`, margin, footerY);
                    doc.text(`Date: ${currentDate}`, pageWidth / 2, footerY, { align: 'center' });
                    doc.text(companyName, pageWidth - margin, footerY, { align: 'right' });
                }
            }

            // Save the PDF
            const safeDept = department.replace(/[^a-zA-Z0-9]/g, '_') || 'All';
            const fileName = `Outstanding_Loan_Report_${safeDept}_${currentDate.replace(/[^0-9]/g, '')}.pdf`;
            doc.save(fileName);
        }
    </script>

@endsection


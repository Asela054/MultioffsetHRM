@extends('layouts.app')

@section('content')

    <main>
        <div class="page-header shadow">
            <div class="container-fluid">
                @include('layouts.reports_nav_bar')
               
            </div>
        </div>

        <div class="container-fluid mt-4">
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
                                <label class="small font-weight-bold text-dark">Location</label>
                                <select name="location" id="location" class="form-control form-control-sm" style="pointer-events: none;" readonly>
                                </select>
                            </div>
                            <div class="col">
                                <label class="small font-weight-bold text-dark">Employee</label>
                                <select name="employee" id="employee" class="form-control form-control-sm">
                                </select>
                            </div>
                            <div class="col">
                                <label class="small font-weight-bold text-dark">Period</label>
                                <div class="input-group input-group-sm">
                                    <input type="date" class="form-control" id="fromdate" name="fromdate">
                                    <input type="date" class="form-control" id="todate" name="todate">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary btn-sm filter-btn float-right" id="btn-filter"> Filter</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
            <div class="card">
                <div class="card-body p-0 p-2">
                    <div class="row">
                        <div class="col-12">
                            <hr class="border-dark">
                        </div>
                        <div class="col-12">
                            <div id="response"></div>
                        </div>
                        <div class="col-12">
                            <div class="center-block fix-width scroll-inner">
                            <table class="table table-striped table-bordered table-sm small nowrap" style="width: 100%" id="attendtable">
                                <thead>
                                <tr>
                                    <th>Employee ID</th>
                                    <th>Name</th>
                                    <th>Annual Total</th>
                                    <th>Annual Taken</th>
                                    <th>Annual Available</th>
                                    <th>Casual Total</th>
                                    <th>Casual Taken</th>
                                    <th>Casual Available</th>
                                    <th>Medical Total</th>
                                    <th>Medical Taken</th>
                                    <th>Medical Available</th>
                                    <th>Total Available</th>
                                </tr>
                                </thead>

                                <tbody>

                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Area End -->
    </main>

@endsection

@section('script')

    <script>
        $(document).ready(function() {

            $('#report_menu_link').addClass('active');
            $('#report_menu_link_icon').addClass('active');
            $('#employeereportmaster').addClass('navbtnactive');

            let company = $('#company');
            let department = $('#department');
            let employee = $('#employee');
            let location = $('#location');

            var companyId = '{{ session("company_id") }}';
            var companyName = '{{ session("company_name") }}';
                    
            if (companyId && companyName) {
                var option = new Option(companyName, companyId, true, true);
                company.append(option).trigger('change');
            }

            var branchId = '{{ session("company_branch_id") }}';
        var branchName = '{{ session("company_branch_name") }}';
        if (branchId && branchName) {
            var option = new Option(branchName, branchId, true, true);
            location.append(option).trigger('change');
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
                    url: '{{url("employee_list_sel2")}}',
                    dataType: 'json',
                    data: function(params) {
                        return {
                            term: params.term || '',
                            page: params.page || 1,
                            department: department.val()
                        }
                    },
                    cache: true
                }
            });


            function load_dt(department, employee, location, fromdate, todate){
                $('#attendtable').DataTable({
                    processing: true,
                    serverSide: true,
                    "lengthMenu": [[10, 25, 50, 100, 500, 1000], [10, 25, 50, 100, 500, 1000]],
                    dom: 'Blfrtip',
                    buttons: [
                        {
                            extend: 'excelHtml5',
                            text: 'Excel',
                            className: 'btn btn-default btn-sm',
                            exportOptions: {
                                //columns: 'th:not(:last-child)'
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
                    ajax: {
                        "url": "{!! route('leave_balance_list') !!}",
                        "data": {'department':department, 'employee':employee, 'location': location , 'fromdate': fromdate, 'todate': todate},
                    },
                    columns: [
                        { data: 'emp_id', name: 'emp_id' },
                        { data: 'emp_name_with_initial', name: 'emp_name_with_initial' },
                        { data: 'total_no_of_annual_leaves', name: 'total_no_of_annual_leaves' },
                        { data: 'total_taken_annual_leaves', name: 'total_taken_annual_leaves' },
                        { data: 'available_no_of_annual_leaves', name: 'available_no_of_annual_leaves' },
                        { data: 'total_no_of_casual_leaves', name: 'total_no_of_casual_leaves' },
                        { data: 'total_taken_casual_leaves', name: 'total_taken_casual_leaves' },
                        { data: 'available_no_of_casual_leaves', name: 'available_no_of_casual_leaves' },
                        { data: 'total_no_of_medical_leaves', name: 'total_no_of_medical_leaves' },
                        { data: 'total_taken_medical_leaves', name: 'total_taken_medical_leaves' },
                        { data: 'available_no_of_medical_leaves', name: 'available_no_of_medical_leaves' },
                        { data: 'totalavaleave', name: 'totalavaleave' }
                    ],
                    "bDestroy": true,
                    "order": [
                        [2, "desc"]
                    ]
                });
            }

            load_dt('', '', '', '', '' );

            $('#formFilter').on('submit',function(e) {
                e.preventDefault();
                let department = $('#department').val();
                let employee = $('#employee').val();
                let location = $('#location').val();
                let fromdate = $('#fromdate').val();
                let todate = $('#todate').val();

                load_dt(department, employee, location, fromdate, todate);
            });

        });

        function generatePDF() {
            const { jsPDF } = window.jspdf;

            // Get current filter values for PDF header
            const fromDate = $('#fromdate').val() || 'Not specified';
            const toDate = $('#todate').val() || 'Not specified';
            const department = $('#department option:selected').text().trim() || 'All';
            const employee = $('#employee option:selected').text().trim() || 'All';
            const location = $('#location option:selected').text().trim() || 'All';
            const companyName = $('#company option:selected').text().trim() || '{{ session("company_name") }}' || 'Company Name';
            const generatedBy = '{{ Auth::user()->name ?? "System User" }}';
            const currentDate = new Date().toLocaleDateString();

            // Get DataTable instance
            const table = $('#attendtable').DataTable();
            const tableData = table.rows({ filter: 'applied' }).data();

            // Initialize PDF in landscape mode for 10 columns
            const doc = new jsPDF('l', 'mm', 'a4');
            const pageWidth = doc.internal.pageSize.getWidth();
            const margin = 10;

            // Add report title
            doc.setFontSize(14);
            doc.setFont('helvetica', 'bold');
            doc.text('Leave Balance Report', pageWidth / 2, 18, { align: 'center' });

            // Add filter information
            doc.setFontSize(8);
            doc.setFont('helvetica', 'normal');

            let yPos = 26;
            doc.text(`Period: ${fromDate} to ${toDate}`, margin, yPos);
            doc.text(`Generated on: ${currentDate}`, pageWidth - margin, yPos, { align: 'right' });

            if (department && department !== 'All') {
                yPos += 5;
                doc.text(`Department: ${department}`, margin, yPos);
            }

            if (employee && employee !== 'All') {
                yPos += 5;
                doc.text(`Employee: ${employee}`, margin, yPos);
            }

            if (location && location !== 'All') {
                yPos += 5;
                doc.text(`Location: ${location}`, margin, yPos);
            }

            // Add a line separator
            yPos += 4;
            doc.setLineWidth(0.3);
            doc.line(margin, yPos, pageWidth - margin, yPos);
            yPos += 4;

            // Prepare table headers matching Reports.csv
            const headers = [
                [
                    { content: 'EPF No', rowSpan: 2, styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Employee Name', rowSpan: 2, styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Leave (Reserved)', colSpan: 3, styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Total Leave', rowSpan: 2, styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Leave (Taken)', colSpan: 3, styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Balance', rowSpan: 2, styles: { halign: 'center', valign: 'middle' } }
                ],
                [
                    { content: 'A/L', styles: { halign: 'center', valign: 'middle' } },
                    { content: 'M/L', styles: { halign: 'center', valign: 'middle' } },
                    { content: 'C/L', styles: { halign: 'center', valign: 'middle' } },
                    { content: 'A/L', styles: { halign: 'center', valign: 'middle' } },
                    { content: 'M/L', styles: { halign: 'center', valign: 'middle' } },
                    { content: 'C/L', styles: { halign: 'center', valign: 'middle' } }
                ]
            ];

            // Check if there's data
            if (!tableData || tableData.length === 0) {
                doc.setFontSize(9);
                doc.setTextColor(255, 0, 0);
                doc.text('No data available for the selected filters', pageWidth / 2, yPos + 20, { align: 'center' });
                doc.save('Leave_Balance_Report_No_Data.pdf');
                return;
            }

            const parseLeaveVal = (val) => parseFloat(String(val ?? '0').replace(/,/g, '')) || 0;
            const body = [];
            let rowCount = 0;

            tableData.each(function(value) {
                const reservedAL = parseLeaveVal(value.total_no_of_annual_leaves);
                const reservedML = parseLeaveVal(value.total_no_of_medical_leaves);
                const reservedCL = parseLeaveVal(value.total_no_of_casual_leaves);
                const totalLeave = reservedAL + reservedML + reservedCL;

                const takenAL = parseLeaveVal(value.total_taken_annual_leaves);
                const takenML = parseLeaveVal(value.total_taken_medical_leaves);
                const takenCL = parseLeaveVal(value.total_taken_casual_leaves);
                const balance = value.totalavaleave !== undefined && value.totalavaleave !== null
                    ? parseLeaveVal(value.totalavaleave)
                    : (totalLeave - (takenAL + takenML + takenCL));

                body.push([
                    value.emp_id || '',
                    value.emp_name_with_initial || '',
                    reservedAL.toFixed(2),
                    reservedML.toFixed(2),
                    reservedCL.toFixed(2),
                    totalLeave.toFixed(2),
                    takenAL.toFixed(2),
                    takenML.toFixed(2),
                    takenCL.toFixed(2),
                    balance.toFixed(2)
                ]);
                rowCount++;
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
                    0: { cellWidth: 22, halign: 'center' },  // EPF No
                    1: { cellWidth: 'auto', halign: 'left' }, // Employee Name
                    2: { cellWidth: 20, halign: 'right' },  // Reserved A/L
                    3: { cellWidth: 20, halign: 'right' },  // Reserved M/L
                    4: { cellWidth: 20, halign: 'right' },  // Reserved C/L
                    5: { cellWidth: 24, halign: 'right' },  // Total Leave
                    6: { cellWidth: 20, halign: 'right' },  // Taken A/L
                    7: { cellWidth: 20, halign: 'right' },  // Taken M/L
                    8: { cellWidth: 20, halign: 'right' },  // Taken C/L
                    9: { cellWidth: 24, halign: 'right' }   // Balance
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
                        doc.text('Leave Balance Report (Continued)', pageWidth / 2, 18, { align: 'center' });
                    }
                }
            });

            // Add summary and footer on last page
            const totalPages = doc.internal.getNumberOfPages();
            if (totalPages > 0) {
                doc.setPage(totalPages);
                const finalY = doc.lastAutoTable ? doc.lastAutoTable.finalY + 10 : 150;

                if (finalY < doc.internal.pageSize.getHeight() - 30 && rowCount > 0) {
                    doc.setFontSize(8);
                    doc.setFont('helvetica', 'bold');
                    doc.text('Report Summary:', margin, finalY);

                    doc.setFont('helvetica', 'normal');
                    doc.setFontSize(7.5);
                    doc.text(`Total Employees: ${rowCount}`, margin, finalY + 6);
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
            const fileName = `Leave_Balance_Report_${safeDept}_${currentDate.replace(/[^0-9]/g, '')}.pdf`;
            doc.save(fileName);
        }
    </script>

@endsection
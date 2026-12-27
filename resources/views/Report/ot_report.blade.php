<?php $page_stitle = 'Report on Employee O.T. Hours '; ?>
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
                            <div class="col-md-3">
                                <label class="small font-weight-bold text-dark">Company</label>
                                <select name="company" id="company" class="form-control form-control-sm" style="pointer-events: none;" readonly>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small font-weight-bold text-dark">Department</label>
                                <select name="department" id="department" class="form-control form-control-sm">
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small font-weight-bold text-dark">Location</label>
                                <select name="location" id="location" class="form-control form-control-sm" style="pointer-events: none;" readonly>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small font-weight-bold text-dark">Employee</label>
                                <select name="employee" id="employee" class="form-control form-control-sm">
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small font-weight-bold text-dark">Type</label>
                                <select name="type" id="type" class="form-control form-control-sm">
                                    <option value="Daily">Daily</option>
                                    <option value="Monthly">Monthly</option>
                                </select>
                            </div>

                            <div class="col-md-3 div_month">
                                <label class="small font-weight-bold text-dark">Month</label>
                                <input type="month" name="month" id="month" class="form-control-sm form-control">
                            </div>

                            <div class="col-md-3 div_date_range">
                                <label class="small font-weight-bold text-dark">Date : From - To</label>
                                <div class="input-group input-group-sm mb-3">
                                    <input type="date" id="from_date" name="from_date" class="form-control form-control-sm border-right-0"
                                           placeholder="yyyy-mm-dd"
                                     >
{{--                                    <div class="input-group-prepend">--}}
{{--                                        <span class="input-group-text" id="inputGroup-sizing-sm"><i class="far fa-calendar"></i></span>--}}
{{--                                    </div>--}}
                                    <input type="date" id="to_date" name="to_date" class="form-control" placeholder="yyyy-mm-dd">
                                </div>
                            </div>
                            <div class="col">
                                <br>
                                <button type="submit" class="btn btn-primary btn-sm filter-btn" id="btn-filter"> Filter</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0 p-2 main_card">
                    <div class="table_outer">
                        <div class="daily_table table-responsive">
                            <table class="table table-striped table-bordered table-sm small" id="ot_report_dt">
                                <thead>
                                <tr id="dt_head">
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>

                        <div class="month_table table-responsive">
                            <table class="table table-striped table-bordered table-sm small" id="ot_report_monthly_dt">
                                <thead>
                                <tr id="dt_head_month">
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{ csrf_field() }}
                </div>
            </div>
        </div>

    </main>

    <div class="modal fade" id="view_more_modal" data-backdrop="static" data-keyboard="false" tabindex="-1"
         aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="staticBackdropLabel">OT Breakdown</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                     <div class="viewRes"></div>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Area End -->

@endsection

@section('script')

    <script>
        $(document).ready(function () {

            $('#report_menu_link').addClass('active');
            $('#report_menu_link_icon').addClass('active');
            $('#employeereportmaster').addClass('navbtnactive');

            $('.table_outer').css('display', 'none');

            let msg = '<div class="alert alert-info alert-dismissible fade show" role="alert">' +
                'Please select a date and filter to load records.' +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span>' +
                '</button>' +
                '</div>';

            $('.main_card').append(msg);

            let company = $('#company');
            let department = $('#department');
            let employee = $('#employee');
            let location = $('#location');
            let type = $('#type');

            var companyId = '{{ session("company_id") }}';
            var companyName = '{{ session("company_name") }}';
                    
            if (companyId && companyName) {
                var option = new Option(companyName, companyId, true, true);
                company.append(option).trigger('change');
            }
            // company.select2({
            //     placeholder: 'Select...',
            //     width: '100%',
            //     allowClear: true,
            //     ajax: {
            //         url: '{{url("company_list_sel2")}}',
            //         dataType: 'json',
            //         data: function(params) {
            //             return {
            //                 term: params.term || '',
            //                 page: params.page || 1
            //             }
            //         },
            //         cache: true
            //     }
            // });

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

            var branchId = '{{ session("company_branch_id") }}';
            var branchName = '{{ session("company_branch_name") }}';

            if (branchId && branchName) {
                var option = new Option(branchName, branchId, true, true);
                location.append(option).trigger('change');
            }

            // location.select2({
            //     placeholder: 'Select...',
            //     width: '100%',
            //     allowClear: true,
            //     ajax: {
            //         url: '{{url("location_list_sel2")}}',
            //         dataType: 'json',
            //         data: function(params) {
            //             return {
            //                 term: params.term || '',
            //                 page: params.page || 1
            //             }
            //         },
            //         cache: true
            //     }
            // });

            type.on('change',function(e) {
                let type_val = $(this).val();
                if(type_val == 'Daily'){
                    $('.div_month').css('display','none');
                    $('.div_date_range').css('display','block');
                    $('#month').val('');
                }else{
                    $('.div_month').css('display','block');
                    $('.div_date_range').css('display','none');
                    $('#from_date').val('');
                    $('#to_date').val('');
                }
            });
            $('.div_month').css('display','none');

            load_dt('');
            function load_dt(department, employee, location, from_date, to_date, type, month){

                $('.alert').remove();
                $('.table_outer').css('display', 'block');

                if(type == 'Daily'){

                    $('.month_table').css('display','none');
                    $('.daily_table').css('display','block');

                    $('#dt_head').html('<th>ETF No</th> ' +
                        '<th>Emp Name</th>' +
                        '<th>Date</th> ' +
                        '<th>From</th> ' +
                        '<th>To</th>' +
                        '<th>Hours</th>' +
                        '<th>Double Hours</th> ' +
                        '<th>Is Holiday</th> ' +
                        '<th>Location</th> ' +
                        '<th>Department</th> ' );

                    $('#ot_report_dt').DataTable({
                        "columnDefs": [
                            {
                                "targets": -3,
                                "orderable": false
                            }
                        ],
                        "lengthMenu": [[10, 25, 50, 100, 500, 1000], [10, 25, 50, 100, 500, 1000]],
                        dom: 'Blfrtip',
                        buttons: [
                            {
                                extend: 'excelHtml5',
                                text: 'Excel',
                                className: 'btn btn-default btn-sm',
                                exportOptions: {
                                    columns: 'th:not(:last-child)'
                                }
                            },
                            {
                                text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
                                className: 'btn btn-danger btn-sm buttons-pdf',
                                action: function (e, dt, node, config) {
                                    generatePDF('Daily');
                                }
                            }
                        ],
                        processing: true,
                        serverSide: true,
                        ajax: {
                            //"url": "{{url('/ot_report_list')}}",
                            "url": "{{url('/ot_approved_list')}}",
                            "data": {'department':department,
                                'employee':employee,
                                'location': location,
                                'from_date': from_date,
                                'to_date': to_date,
                                'type': type,
                                'month': month
                            }
                        },

                        columns: [
                            { data: 'emp_id' },
                            { data: 'emp_name_with_initial' },
                            { data: 'date' },
                            { data: 'from' },
                            { data: 'to' },
                            { data: 'hours' },
                            { data: 'double_hours' },
                            { data: 'is_holiday' },
                            { data: 'b_location' },
                            { data: 'dept_name' }
                        ],
                        "bDestroy": true,
                        "order": [[ 2, "desc" ]],
                    });
                }
                else if(type == 'Monthly'){

                    $('.month_table').css('display','block');
                    $('.daily_table').css('display','none');

                    $('#dt_head_month').html('<th>Emp ID</th> ' +
                        '<th>Emp Name</th>' +
                        '<th>Month</th> ' +
                        '<th>Work Days</th> ' +
                        '<th>Leave Days</th>' +
                        '<th>No Pay Days</th>' +
                        '<th>O.T. Hours</th> ' +
                        '<th>Double O.T. Hours</th> ' +
                        '<th>Location</th> ' +
                        '<th>Department</th> ' );

                    $('#ot_report_monthly_dt').DataTable({
                        "columnDefs": [
                            {
                                "targets": -3,
                                "orderable": false
                            }
                        ],
                        "lengthMenu": [[10, 25, 50, 100, 500, 1000], [10, 25, 50, 100, 500, 1000]],
                        dom: 'Blfrtip',
                        buttons: [
                            {
                                extend: 'excelHtml5',
                                text: 'Excel',
                                className: 'btn btn-default btn-sm',
                                exportOptions: {
                                    columns: 'th:not(:last-child)'
                                }
                            },
                            {
                                text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
                                className: 'btn btn-danger btn-sm buttons-pdf',
                                action: function (e, dt, node, config) {
                                    generatePDF('Monthly');
                                }
                            }
                        ],
                        processing: true,
                        serverSide: true,
                        ajax: {
                            "url": "{{url('/ot_report_list_month')}}",
                            "data": {
                                'department':department,
                                'employee':employee,
                                'location': location,
                                'from_date': from_date,
                                'to_date': to_date,
                                'type': type,
                                'month': month
                            }
                        },

                        columns: [
                            { data: 'emp_id' },
                            { data: 'emp_name_with_initial' },
                            { data: 'month' },
                            { data: 'work_days' },
                            { data: 'leave_days' },
                            { data: 'no_pay_days' },
                            { data: 'normal_rate_otwork_hrs' },
                            { data: 'double_rate_otwork_hrs' },
                            { data: 'b_location' },
                            { data: 'dept_name' }
                        ],
                        "bDestroy": true,
                        "order": [[ 2, "desc" ]],
                    });
                }


            }

            $('#formFilter').on('submit',function(e) {
                let department = $('#department').val();
                let employee = $('#employee').val();
                let location = $('#location').val();
                let from_date = $('#from_date').val();
                let to_date = $('#to_date').val();
                let type = $('#type').val();
                let month = $('#month').val();

                if (type == 'Monthly'){
                    if (month == ''){
                        alert('Please select month');
                        return false;
                    }
                }

                e.preventDefault();

                load_dt(department, employee, location, from_date, to_date, type, month);
            });

            $(document).on('click','.view_more',function(e){
                let emp_id = $(this).data('id');
                let date = $(this).data('date');

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: "{{route('ot_report_list_view_more')}}",
                    type: "POST",
                    dataType: "json",
                    data: {
                        'emp_id': emp_id,
                        'date': date,
                    },
                    success: function(res) {
                        //json
                        let ot_breakdown = res.ot_breakdown;
                        let att_data = res.att_data;

                        let ot_breakdown_html = '';
                        ot_breakdown_html += '<table class="table table-sm mb-3">';

                        ot_breakdown_html += '<tr>';
                        ot_breakdown_html += '<th>Employee</th>';
                        ot_breakdown_html += '<td> '+att_data.employee+' </td>';
                        ot_breakdown_html += '<td> </td>';
                        ot_breakdown_html += '<td> </td>';
                        ot_breakdown_html += '</tr>';

                        ot_breakdown_html += '<tr>';
                        ot_breakdown_html += '<th>Check In Time</th>';
                        ot_breakdown_html += '<td> '+att_data.check_in_time+' </td>';
                        ot_breakdown_html += '<td> Check Out Time</td>';
                        ot_breakdown_html += '<td> '+att_data.check_out_time+' </td>';
                        ot_breakdown_html += '</tr>';

                        ot_breakdown_html += '</table>';


                        ot_breakdown_html += '<table class="table table-sm table-bordered table-striped">';
                        ot_breakdown_html += '<thead>';
                        ot_breakdown_html += '<tr>';
                        ot_breakdown_html += '<th>Date</th>';
                        ot_breakdown_html += '<th>Day</th>';
                        ot_breakdown_html += '<th>From</th>';
                        ot_breakdown_html += '<th>To</th>';
                        ot_breakdown_html += '<th>Normal Hours</th>';
                        ot_breakdown_html += '<th>Double Hours</th>';
                        ot_breakdown_html += '<th>Is Holiday</th>';

                        ot_breakdown_html += '</tr>';
                        ot_breakdown_html += '</thead>';

                        ot_breakdown_html += '<tbody>';

                        $.each(ot_breakdown, function(key, value) {
                            ot_breakdown_html += '<tr>';
                            ot_breakdown_html += '<td>'+value.date+'</td>';
                            ot_breakdown_html += '<td>'+value.day_name+'</td>';
                            ot_breakdown_html += '<td>'+value.from+'</td>';
                            ot_breakdown_html += '<td>'+value.to+'</td>';
                            ot_breakdown_html += '<td>'+value.hours+'</td>';
                            ot_breakdown_html += '<td>'+value.double_hours+'</td>';
                            ot_breakdown_html += '<td>'+value.is_holiday+'</td>';
                            ot_breakdown_html += '</tr>';
                        })

                        ot_breakdown_html += '<tr>';
                        ot_breakdown_html += '<td> </td>';
                        ot_breakdown_html += '<td> </td>';
                        ot_breakdown_html += '<td> </td>';
                        ot_breakdown_html += '<td> </td>';
                        ot_breakdown_html += '<td> '+res.normal_rate_otwork_hrs+' </td>';
                        ot_breakdown_html += '<td> '+ res.double_rate_otwork_hrs +' </td>';
                        ot_breakdown_html += '<td> </td>';
                        ot_breakdown_html += '</tr>';


                        ot_breakdown_html += '</tbody>';
                        ot_breakdown_html += '</table>';

                        $('#view_more_modal').modal('show');
                        $('#view_more_modal .viewRes').html(ot_breakdown_html);
                    },
                    error: function(xhr, status, error) {
                        console.log(xhr);
                    }
                });
            });

        });

        function generatePDF(reportType) {
            const { jsPDF } = window.jspdf;

            // Get current filter values for PDF header
            const fromDate = $('#from_date').val() || 'Not specified';
            const toDate = $('#to_date').val() || 'Not specified';
            const month = $('#month').val() || 'Not specified';
            const department = $('#department option:selected').text().trim() || 'All';
            const employee = $('#employee option:selected').text().trim() || 'All';
            const location = $('#location option:selected').text().trim() || 'All';
            const companyName = $('#company option:selected').text().trim() || '{{ session("company_name") }}' || 'Company Name';
            const generatedBy = '{{ Auth::user()->name ?? "System User" }}';
            const currentDate = new Date().toLocaleDateString();

            const isDaily = reportType === 'Daily';
            const tableSelector = isDaily ? '#ot_report_dt' : '#ot_report_monthly_dt';
            const table = $(tableSelector).DataTable();
            const tableData = table.rows({ filter: 'applied' }).data();

            // Initialize PDF in portrait mode
            const doc = new jsPDF('p', 'mm', 'a4');
            const pageWidth = doc.internal.pageSize.getWidth();
            const margin = 10;

            // Add report title
            doc.setFontSize(14);
            doc.setFont('helvetica', 'bold');
            doc.text('Overtime Report', pageWidth / 2, 18, { align: 'center' });

            // Add filter information
            doc.setFontSize(8);
            doc.setFont('helvetica', 'normal');

            let yPos = 26;
            if (isDaily) {
                doc.text(`Date Range: ${fromDate} to ${toDate}`, margin, yPos);
            } else {
                doc.text(`Month: ${month}`, margin, yPos);
            }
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
            const dateOrMonthHeader = isDaily ? 'Date' : 'Month';
            const headers = [
                [
                    { content: 'Epf No', rowSpan: 2, styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Employee Name', rowSpan: 2, styles: { halign: 'center', valign: 'middle' } },
                    { content: dateOrMonthHeader, rowSpan: 2, styles: { halign: 'center', valign: 'middle' } },
                    { content: 'No of OT Hours', colSpan: 2, styles: { halign: 'center', valign: 'middle' } }
                ],
                [
                    { content: 'Normal', styles: { halign: 'center', valign: 'middle' } },
                    { content: 'Holiday', styles: { halign: 'center', valign: 'middle' } }
                ]
            ];

            // Check if there's data
            if (!tableData || tableData.length === 0) {
                doc.setFontSize(9);
                doc.setTextColor(255, 0, 0);
                doc.text('No data available for the selected filters', pageWidth / 2, yPos + 20, { align: 'center' });
                doc.save(`Overtime_Report_${reportType}_No_Data.pdf`);
                return;
            }

            const body = [];
            let rowCount = 0;
            let totalNormalHours = 0;
            let totalHolidayHours = 0;

            tableData.each(function(value) {
                let dateOrMonth = '';
                let normalHours = 0;
                let holidayHours = 0;

                if (isDaily) {
                    dateOrMonth = value.date || '';
                    if (dateOrMonth && dateOrMonth !== '0000-00-00') {
                        const dateParts = dateOrMonth.split('-');
                        if (dateParts.length === 3) {
                            dateOrMonth = `${dateParts[2]}/${dateParts[1]}/${dateParts[0]}`;
                        }
                    }
                    normalHours = parseFloat(value.hours) || 0;
                    holidayHours = parseFloat(value.double_hours) || 0;
                } else {
                    dateOrMonth = value.month || month || '';
                    normalHours = parseFloat(String(value.normal_rate_otwork_hrs || '0').replace(/,/g, '')) || 0;
                    holidayHours = parseFloat(String(value.double_rate_otwork_hrs || '0').replace(/,/g, '')) || 0;
                }

                totalNormalHours += normalHours;
                totalHolidayHours += holidayHours;

                body.push([
                    value.emp_id || '',
                    value.emp_name_with_initial || '',
                    dateOrMonth,
                    normalHours.toFixed(2),
                    holidayHours.toFixed(2)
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
                    0: { cellWidth: 25, halign: 'center' },  // Epf No
                    1: { cellWidth: 'auto', halign: 'left' }, // Employee Name
                    2: { cellWidth: 30, halign: 'center' }, // Date / Month
                    3: { cellWidth: 28, halign: 'right' },  // Normal OT Hours
                    4: { cellWidth: 28, halign: 'right' }   // Holiday OT Hours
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
                        doc.text('Overtime Report (Continued)', pageWidth / 2, 18, { align: 'center' });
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
                    doc.text(`Total Normal OT Hours: ${totalNormalHours.toFixed(2)}`, margin, finalY + 11);
                    doc.text(`Total Holiday OT Hours: ${totalHolidayHours.toFixed(2)}`, margin, finalY + 16);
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
            const fileName = `Overtime_Report_${reportType}_${currentDate.replace(/[^0-9]/g, '')}.pdf`;
            doc.save(fileName);
        }
    </script>

@endsection


<?php $page_stitle = 'Report on Late Attendance - Multi Offset HRM'; ?>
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
                            <select name="department" id="department" class="form-control form-control-sm" required>
                            </select>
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
            <div class="card-body p-0 p-2">
                <div class="row">
                    <div class="col-12">
                        <table class="table table-striped table-bordered table-sm small" id="attendtable">
                            <thead>
                                <tr>
                                    <th>Employee ID</th> 
                                    <th>Name</th>   
                                    <th>Department</th>
                                    <th>Check In</th>
                                    <th>Late Time</th>   
                                    <th>Check Out</th>   
                                    <th>Early Time</th>   
                                    <th>Date</th>
                                    <th>Action</th>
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

    <!-- Modal Area Start -->
    <div class="modal fade" id="AttendviewModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <h5 class="modal-title" id="staticBackdropLabel">Attendant Update</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <div id="message"></div>
                            <table id='attendTable' class="table table-striped table-bordered table-sm small">
                                <thead>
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
    <div class="modal fade" id="confirmModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header p-2">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col text-center">
                            <h4 class="font-weight-normal">Are you sure you want to remove this data?</h4>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" name="ok_button" id="ok_button" class="btn btn-danger px-3 btn-sm">OK</button>
                    <button type="button" class="btn btn-dark px-3 btn-sm" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Area End -->
</main>
              
@endsection

@section('script')

<script>


$(document).ready(function () {

    $('#report_menu_link').addClass('active');
    $('#report_menu_link_icon').addClass('active');
    $('#employeereportmaster').addClass('navbtnactive');

    let company = $('#company');
    let department = $('#department');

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

    load_dt('');
    function load_dt(department){
        $('#attendtable').DataTable({
            "columnDefs": [
                {
                    "targets": -1,
                    "orderable": false
                },
                {
                    "targets": -2,
                    "orderable": false
                },
                {
                    "targets": -3,
                    "orderable": false
                },
                {
                    "targets": -4,
                    "orderable": false
                },
                {
                    "targets": -5,
                    "orderable": false
                },
                {
                    "targets": -6,
                    "orderable": false
                },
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
                        generatePDF();
                    }
                }
            ],
            processing: true,
            serverSide: true,
            ajax: {
                "url": "{{url('/late_attendance_report_list')}}",
                "data": {'department':department},
            },
            columns: [
                { data: 'uid' },
                { data: 'emp_name_with_initial' },
                { data: 'dept_name' },
                { data: 'firstintime' },
                { data: 'date_diff' },
                { data: 'lastintime' },
                { data: 'date_diff_2' },
                { data: 'attendances' },
                { data: 'uid' ,
                    render : function ( data, type, row, meta ) {

                        return type === 'display'  ?
                            ' <button class="view_button btn btn-outline-dark btn-sm" name="view_button" ' +
                            'data-uid="'+row['uid'] +'" ' +
                            'data-date="'+row['date'] +'" ' +
                            'data-name="'+row['emp_name_with_initial'] +'" ' +
                            '><i class="fas fa-eye"></i></button> ' +
                            ' '
                            : data;
                    }},
            ],
            "bDestroy": true,
            "order": [[ 0, "desc" ]],
        });
    }

    $('#formFilter').on('submit',function(e) {
        e.preventDefault();
        let department = $('#department').val();

        load_dt(department);
    });


});
$(document).ready(function () {


    var date = new Date();

    // $('#formModaladd #timestamp').datepicker({
    //     todayBtn: 'linked',
    //     format: 'yyyy-mm-dd',
    //     autoclose: true
    // });
    //
    // $('#formModal #adtimestamp').datepicker({
    //     todayBtn: 'linked',
    //     format: 'yyyy-mm-dd',
    //     autoclose: true
    // });

    $('#create_record').click(function () {
        $('.modal-title').text('Add New Attendance');
        $('#action_button').val('Add');
        $('#action').val('Add');
        $('#form_result').html('');

        $('#formModaladd').modal('show');
    });
    $('#formModaladd #uid').change(function () {
        var id = $(this).val();
        // alert(id);
        $('#formModaladd #id').val(id);
    })


    $('#formAdd').on('submit', function (event) {
        event.preventDefault();
        var action_url = '';


        if ($('#action').val() == 'Add') {
            action_url = "{{ route('Attendance.store') }}";
        }

        if ($('#action').val() == 'Edit') {
            action_url = "{{ route('Attendance.update') }}";
        }

        $.ajax({
            url: action_url,
            method: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function (data) {

                var html = '';
                if (data.errors) {
                    html = '<div class="alert alert-danger">';
                    for (var count = 0; count < data.errors.length; count++) {
                        html += '<p>' + data.errors[count] + '</p>';
                    }
                    html += '</div>';
                }
                if (data.success) {
                    html = '<div class="alert alert-success">' + data.success + '</div>';
                    $('#formAdd')[0].reset();
                    // $('#titletable').DataTable().ajax.reload();
                    location.reload();
                }
                $('#form_result1').html(html);
            }
        });
    });

    $(document).on('click', '.edit', function () {
        var aid = $(this).attr('id');
        // alert(aid);
        $('#form_result').html('');
        $.ajax({
            url: "/Attendance/" + aid + "/edit",
            dataType: "json",
            success: function (data) {
                $('#uid').val(data.result.uid);
                $('#id').val(data.result.id);
                $('#state').val(data.result.state);
                $('#timestamp').val(data.result.timestamp);
                $('#hidden_id').val(aid);
                $('.modal-title').text('Edit Attendent');
                $('#action_button').val('Edit');
                $('#action').val('Edit');
                $('#formModaladd').modal('show');
            }
        })
    });


    var user_id;

    $(document).on('click', '.delete', function () {
        user_id = $(this).attr('id');
        $('#confirmModal').modal('show');
    });

    $('#ok_button').click(function () {
        $.ajax({
            url: "Attendance/destroy/" + user_id,
            beforeSend: function () {
                $('#ok_button').text('Deleting...');
            },
            success: function (data) {
                setTimeout(function () {
                    $('#confirmModal').modal('hide');
                    $('#user_table').DataTable().ajax.reload();
                    alert('Data Deleted');
                }, 2000);
                location.reload();
            }
        })
    });

    $(document).on('click', '.getdata', function () {

        var device = $('#device').val();
        if (device != '') {
            $('#getdataModal').modal('show');


        } else {
            alert('Select Location');
        }

    });

    $('#comfirm_button').click(function () {

        var device = $('#device').val();
        var _token = $('input[name="_token"]').val();
        $.ajax({
            url: "{{ route('Attendance.getdevicedata') }}",
            method: "POST",
            data: {
                device: device,
                _token: _token
            },
            dataType: "json",
            beforeSend: function () {
                $('#comfirm_button').text('Procesing...');
            },
            success: function (data) {
                setTimeout(function () {
                    $('#confirmModal').modal('hide');
                }, 100);
                location.reload();
            },

            error: function (data) {
                $('#message').html(data);
            }

        })
    });

    $(document).on('click', '.edit_button', function () {
        id = $(this).attr('uid');
        date = $(this).attr('data-date');
        emp_name_with_initial = $(this).attr('data-name');


        var formdata = {
            _token: $('input[name=_token]').val(),
            id: id,
            date: date
        };
        // alert(date);
        $('#form_result').html('');
        $.ajax({
            url: "AttendentUpdate",
            dataType: "json",
            data: formdata,
            success: function (data) {
                $('.modal-title').text('Edit Attendent');
                $('#AttendviewModal').modal('show');
                var htmlhead = '';
                htmlhead += '<tr><td>Emp ID :' + id + '</td><td >Name :' + emp_name_with_initial + '</td></tr>';
                htmlhead += '<tr><th>User id</th><th>Timestamp</th><th>Action</th>';
                var html = '';

                html += '<tr>';
                html += '<td id="aduserid">' + id + '</td>';
                html += '<td contenteditable> <input type="datetime-local" id="adtimestamp" name="adtimestamp" placeholder="YYYY-MM-DD - HH:ii p" ></td>';
                html += '<td><button type="button" class="btn btn-success btn-xs" id="add">Add</button></td></tr>';
                for (var count = 0; count < data.length; count++) {
                    html += '<tr>';
                    html += '<td  >' + data[count].uid + '</td>';
                    html += '<td contenteditable class="timestamp" data-timestamp="timestamp" data-id="' + data[count].id + '">' + data[count].timestamp + '</td>';
                    html += '<td><button type="button" class="btn btn-danger btn-xs addelete" id="' + data[count].id + '">Delete</button></td></tr>';
                }
                $('#attendTable thead').html(htmlhead);
                $('#attendTable tbody').html(html);
            }
        })
    });

    $(document).on('click', '#add', function () {
        var _token = $('input[name="_token"]').val();
        var userid = $('#aduserid').text();
        var timestamp = $('#adtimestamp').val();
        //alert(userid);
        if (userid != '' && timestamp != '') {
            $.ajax({
                url: "AttendentInsertLive",
                method: "POST",
                data: {
                    userid: userid,
                    timestamp: timestamp,
                    _token: _token
                },
                success: function (data) {
                    $('#message').html(data);
                    $('#AttendviewModal').modal('hide');
                    location.reload();
                }
            });
        } else {
            $('#message').html("<div class='alert alert-danger'>Both Fields are required</div>");
        }
    });

    $(document).on('blur', '.timestamp', function () {
        var _token = $('input[name="_token"]').val();
        var timestamp = $(this).data("timestamp");
        var timestamp = $(this).text();
        var id = $(this).data("id");

        if (timestamp != '') {


            $.ajax({
                url: "AttendentUpdateLive",
                method: "POST",
                data: {
                    id: id,
                    timestamp: timestamp,
                    _token: _token
                },
                success: function (data) {
                    $('#message').html(data);
                    $('#AttendviewModal').modal('hide');
                    location.reload();
                }
            })
        } else {
            $('#message').html("<div class='alert alert-danger'>Enter some value</div>");
        }
    });

    $(document).on('click', '.addelete', function () {
        var id = $(this).attr("id");
        var _token = $('input[name="_token"]').val();

        if (confirm("Are you sure you want to delete this records?")) {
            $.ajax({
                url: "AttendentDeleteLive",
                method: "POST",
                data: {
                    id: id,
                    _token: _token
                },
                success: function (data) {
                    $('#message').html(data);
                    location.reload()
                }
            });
        }
    });

});

$(document).on('click', '.view_button', function () {
    id = $(this).attr('data-uid');
    date = $(this).attr('data-date');
    emp_name_with_initial = $(this).attr('data-name');


    var formdata = {
        _token: $('input[name=_token]').val(),
        id: id,
        date: date
    };
    // alert(date);
    $('#form_result').html('');
    $.ajax({
        url: "LateAttendentView",
        dataType: "json",
        data: formdata,
        success: function (data) {
            $('#AttendviewModal').modal('show');
            $('.modal-title').text('View Attendent');
            var htmlhead = '';
            htmlhead += '<tr><td>Emp ID :' + id + '</td><td colspan="2" >Name :' + emp_name_with_initial + '</td></tr>';
            htmlhead += '<tr><th>TimeStamp</th><th>OnDuty Time</th><th>OffDuty Time</th>';
            var html = '';
            html += '<tr>';


            for (var count = 0; count < data.length; count++) {
                html += '<tr>';
                html += '<td contenteditable class="timestamp" data-timestamp="timestamp" data-id="' + data[count].id + '">' + data[count].timestamp + '</td>';
                html += '<td contenteditable class="timestamp" data-timestamp="timestamp" data-id="' + data[count].id + '">' + data[count].onduty_time + '</td>';
                html += '<td contenteditable class="timestamp" data-timestamp="timestamp" data-id="' + data[count].id + '">' + data[count].offduty_time + '</td>';

            }
            $('#attendTable thead').html(htmlhead);
            $('#attendTable tbody').html(html);
        }
    })
});

function generatePDF() {
    const { jsPDF } = window.jspdf;

    // Get current filter values for PDF header
    const department = $('#department option:selected').text().trim() || 'All';
    const companyName = $('#company option:selected').text().trim() || '{{ session("company_name") }}' || 'Company Name';
    const generatedBy = '{{ Auth::user()->name ?? "System User" }}';
    const currentDate = new Date().toLocaleDateString();

    // Get DataTable instance
    const table = $('#attendtable').DataTable();
    const tableData = table.rows({ filter: 'applied' }).data();

    // Initialize PDF in portrait mode
    const doc = new jsPDF('p', 'mm', 'a4');
    const pageWidth = doc.internal.pageSize.getWidth();
    const margin = 10;

    // Add report title
    doc.setFontSize(14);
    doc.setFont('helvetica', 'bold');
    doc.text('Lateness Analysis Report', pageWidth / 2, 18, { align: 'center' });

    // Add filter information
    doc.setFontSize(8);
    doc.setFont('helvetica', 'normal');

    let yPos = 26;
    doc.text(`Department: ${department}`, margin, yPos);
    doc.text(`Generated on: ${currentDate}`, pageWidth - margin, yPos, { align: 'right' });

    // Add a line separator
    yPos += 4;
    doc.setLineWidth(0.3);
    doc.line(margin, yPos, pageWidth - margin, yPos);
    yPos += 4;

    // Prepare table headers matching Reports.csv
    const headers = [[
        'EPF No',
        'Employee Name',
        'Date',
        'Shift (Weekday/Weekend)',
        'Late Arrival (Time)'
    ]];

    // Check if there's data
    if (!tableData || tableData.length === 0) {
        doc.setFontSize(9);
        doc.setTextColor(255, 0, 0);
        doc.text('No data available for the selected filters', pageWidth / 2, yPos + 20, { align: 'center' });
        doc.save('Lateness_Analysis_Report_No_Data.pdf');
        return;
    }

    const body = [];
    let rowCount = 0;

    tableData.each(function(value) {
        const rawDate = (value.attendances || value.date || '').toString().trim();
        let formattedDate = rawDate;
        let shiftType = '';

        if (rawDate && rawDate !== '0000-00-00') {
            const datePart = rawDate.substring(0, 10);
            const parts = datePart.split('-');
            if (parts.length === 3) {
                const year = parseInt(parts[0], 10);
                const month = parseInt(parts[1], 10);
                const day = parseInt(parts[2], 10);
                if (!isNaN(year) && !isNaN(month) && !isNaN(day)) {
                    formattedDate = `${parts[2]}/${parts[1]}/${parts[0]}`;
                    const dateObj = new Date(year, month - 1, day);
                    const dayOfWeek = dateObj.getDay();
                    shiftType = (dayOfWeek === 0 || dayOfWeek === 6) ? 'Weekend' : 'Weekday';
                }
            }
        }

        body.push([
            value.uid || '',
            value.emp_name_with_initial || '',
            formattedDate,
            shiftType,
            value.date_diff || ''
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
            0: { cellWidth: 25, halign: 'center' },  // EPF No
            1: { cellWidth: 'auto', halign: 'left' }, // Employee Name
            2: { cellWidth: 28, halign: 'center' }, // Date
            3: { cellWidth: 42, halign: 'center' }, // Shift (Weekday/Weekend)
            4: { cellWidth: 38, halign: 'center' }  // Late Arrival (Time)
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
                doc.text('Lateness Analysis Report (Continued)', pageWidth / 2, 18, { align: 'center' });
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
            doc.text(`Total Records: ${rowCount}`, margin, finalY + 6);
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
    const fileName = `Lateness_Analysis_Report_${safeDept}_${currentDate.replace(/[^0-9]/g, '')}.pdf`;
    doc.save(fileName);
}
</script>

@endsection
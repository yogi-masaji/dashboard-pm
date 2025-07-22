@extends('Layouts.app')
@section('content')
    <!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Income | Dashboard</title>

        <!-- Favicon -->
        <link rel="icon" href="{{ asset('cp.ico') }}">

        <!-- Styles -->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
        <!-- Easepick -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@easepick/bundle@1.2.1/dist/index.css" />

        <style>
            body {
                font-family: 'Nunito', sans-serif;
                background-color: #f4f6f9;
            }

            #card_header {
                background-color: #3c4b64;
                color: white;
            }

            .card {
                background-color: #ffffff;
                border: none;
                box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
            }

            label {
                color: rgb(0, 0, 0) !important;
                font-weight: 600;
            }

            .text-white {
                color: white !important;
            }

            .loading {
                position: fixed;
                z-index: 9999;
                height: 2em;
                width: 2em;
                overflow: visible;
                margin: auto;
                top: 0;
                left: 0;
                bottom: 0;
                right: 0;
                border: 4px solid rgba(0, 0, 0, 0.2);
                border-top-color: #000000;
                border-radius: 50%;
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                to {
                    transform: rotate(360deg);
                }
            }

            #json_output {
                background-color: #1e2732;
                color: #a9c5e8;
                padding: 15px;
                border-radius: 5px;
                white-space: pre-wrap;
                word-wrap: break-word;
            }

            .easepick-wrapper {
                z-index: 1060;
            }
        </style>
    </head>

    <body>
        <div class="loading" style="display:none;"></div>
        <div class="container-fluid px-4 py-4">
            <div class="card h-100">
                <div class="d-flex justify-content-between px-3 py-2 mb-1 align-items-center" id="card_header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-money-bill-wave-alt fa-2x"></i>
                        <h4 class="header text-light ml-3 mb-0">Income</h4>
                    </div>
                    <p class="card-text font-weight-light font-italic mb-0">{{ now()->format('d F Y') }}</p>
                </div>
                <div class="card-body">
                    <div class="container-fluid">
                        <form id="formPicker">
                            @csrf
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label>Select Report</label>
                                    <select id="income_type" name="income_type" class="form-control">
                                        <option value="" disabled selected>-- Choose Report --</option>
                                        <option value="rekap_income">Rekap Income</option>
                                        <option value="igh">IGH</option>
                                        <option value="income">Income</option>
                                        <option value="income_payment">Income Payment</option>
                                        <option value="income_lost_ticket">Income Lost Ticket</option>
                                    </select>
                                </div>
                                <div class="col-md-4 form-group" id="datepicker_div" style="display: none;">
                                    <label>Date </label>
                                    <input id="datepicker" class="form-control" />
                                </div>
                                <div class="col-md-4 form-group" id="payment_method_div" style="display: none;">
                                    <label>Select Payment</label>
                                    <select id="payment_method" name="payment_method" class="form-control">
                                        @foreach ($paymentMethods as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <button type="submit" id="btn_submit" class="btn btn-info">Cari</button>
                                    <button type="button" id="btn_export" class="btn btn-success" disabled>Export to
                                        Excel</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <hr>

                    <!-- Result area -->
                    <div id="result_area" class="mt-3" style="display: none;">
                        <h3 id="report_title" class="text-center" style="color: black;"></h3>
                        <h4 id="report_period" class="text-center mb-3" style="color: black;"></h4>

                        <div class="table-responsive" id="table_income_payment_wrapper">
                            <table class="table table-striped table-bordered " id="table-member">
                                <thead>
                                    <tr>
                                        <th rowspan="2">Tgl</th>
                                        <th rowspan="2">Hari</th>
                                        <th colspan="2" class="text-center">Mobil</th>
                                        <th colspan="2" class="text-center">Motor</th>
                                        <th colspan="2" class="text-center">Box</th>
                                        <th colspan="2" class="text-center">Total</th>
                                        <th rowspan="2" id="th-mobil-box" class="text-center">Payment Mobil + Box</th>
                                        <th rowspan="2" id="th-motor" class="text-center">Payment Motor</th>
                                    </tr>
                                    <tr>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                    </tr>
                                </thead>
                                <tbody id="table-body-member"></tbody>
                                <tfoot id="table-foot-member"></tfoot>
                            </table>
                        </div>

                        <!-- NEW: Table for Lost Ticket -->
                        <div class="table-responsive" id="table_lost_ticket_wrapper" style="display: none;">
                            <table class="table table-striped table-bordered" id="table-lost-ticket">
                                <thead>
                                    <tr>
                                        <th rowspan="3">Tgl</th>
                                        <th rowspan="3">Hari</th>
                                        <th colspan="10" class="text-center">Mobil</th>
                                        <th colspan="10" class="text-center">Motor</th>
                                        <th colspan="10" class="text-center">Box</th>
                                        <th colspan="10" class="text-center">Total</th>
                                        <th rowspan="2" colspan="2" class="text-center">Grand Total</th>
                                    </tr>
                                    <tr>
                                        <!-- Mobil -->
                                        <th colspan="2">QRIS</th>
                                        <th colspan="2">Flazz</th>
                                        <th colspan="2">Emoney</th>
                                        <th colspan="2">Brizzi</th>
                                        <th colspan="2">Tapcash</th>
                                        <!-- Motor -->
                                        <th colspan="2">QRIS</th>
                                        <th colspan="2">Flazz</th>
                                        <th colspan="2">Emoney</th>
                                        <th colspan="2">Brizzi</th>
                                        <th colspan="2">Tapcash</th>
                                        <!-- Box -->
                                        <th colspan="2">QRIS</th>
                                        <th colspan="2">Flazz</th>
                                        <th colspan="2">Emoney</th>
                                        <th colspan="2">Brizzi</th>
                                        <th colspan="2">Tapcash</th>
                                        <!-- Total -->
                                        <th colspan="2">QRIS</th>
                                        <th colspan="2">Flazz</th>
                                        <th colspan="2">Emoney</th>
                                        <th colspan="2">Brizzi</th>
                                        <th colspan="2">Tapcash</th>

                                    </tr>
                                    <tr>
                                        <!-- Mobil -->
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <!-- Motor -->
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <!-- Box -->
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <!-- Total -->
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <th>Qty</th>
                                        <th>Inc</th>
                                        <!-- Grand Total -->
                                        <th>Qty</th>
                                        <th>Inc</th>
                                    </tr>
                                </thead>
                                <tbody id="table-body-lost-ticket"></tbody>
                                <tfoot id="table-foot-lost-ticket"></tfoot>
                            </table>
                        </div>


                        <div id="json_output_wrapper" style="display: none;">
                            <pre id="json_output"></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scripts -->
        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@easepick/bundle@1.2.1/dist/index.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

        <script>
            $(document).ready(function() {
                let rawDataForExport = null;
                let startDate, endDate;
                let currentReportType = '';

                // Initialize easepick
                const picker = new easepick.create({
                    element: document.getElementById('datepicker'),
                    css: [
                        'https://cdn.jsdelivr.net/npm/@easepick/bundle@1.2.1/dist/index.css',
                    ],
                    plugins: ['RangePlugin'],
                    RangePlugin: {
                        autoApply: true
                    },
                    setup(picker) {
                        picker.on('select', (e) => {
                            const {
                                start,
                                end
                            } = e.detail;
                            const formatDate = (date) => {
                                if (!date) return null;
                                const d = new Date(date),
                                    month = '' + (d.getMonth() + 1),
                                    day = '' + d.getDate(),
                                    year = d.getFullYear();
                                return [year, month.padStart(2, '0'), day.padStart(2, '0')].join(
                                    '-');
                            }
                            startDate = formatDate(start);
                            endDate = formatDate(end);
                        });
                    }
                });

                $('#income_type').on('change', function() {
                    const selectedReport = $(this).val();
                    currentReportType = selectedReport;
                    $('#result_area').hide();
                    $('#btn_export').prop('disabled', true);

                    if (selectedReport) {
                        $('#datepicker_div').show();
                        if (selectedReport === 'income_payment') {
                            $('#payment_method_div').show();
                        } else {
                            $('#payment_method_div').hide();
                        }
                    } else {
                        $('#datepicker_div').hide();
                        $('#payment_method_div').hide();
                    }
                });


                $('#formPicker').on('submit', function(e) {
                    e.preventDefault();
                    if (!currentReportType) {
                        alert('Mohon pilih jenis laporan terlebih dahulu.');
                        return;
                    }
                    if (!startDate || !endDate) {
                        alert('Mohon pilih rentang tanggal terlebih dahulu.');
                        return;
                    }

                    $('.loading').css("display", "block");
                    $('#btn_export').prop('disabled', true);
                    $('#result_area').hide();
                    rawDataForExport = null;

                    let url = '';
                    let data = {
                        _token: "{{ csrf_token() }}",
                        tgl_awal: startDate,
                        tgl_akhir: endDate
                    };

                    switch (currentReportType) {
                        case 'income_payment':
                            url = "{{ route('income.get') }}";
                            data.payment_method = $('#payment_method').val();
                            const paymentText = $('#payment_method').find('option:selected').text();
                            $('#report_title').text('Income Penggunaan ' + paymentText);
                            break;
                        case 'income_lost_ticket':
                            url = "{{ route('income.lost.get') }}";
                            $('#report_title').text('Income Lost Ticket');
                            break;
                        case 'rekap_income':
                        case 'igh':
                        case 'income':
                            url = ""; // Placeholder for future reports
                            $('#report_title').text($(this).find('option:selected').text());
                            break;
                        default:
                            $('.loading').css("display", "none");
                            alert('Jenis laporan tidak valid.');
                            return;
                    }

                    const formatted_tgl_awal = new Date(startDate).toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    });
                    const formatted_tgl_akhir = new Date(endDate).toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    });
                    $('#report_period').text('Periode: ' + formatted_tgl_awal + ' - ' + formatted_tgl_akhir);

                    if (!url) {
                        $('.loading').css("display", "none");
                        $('#result_area').show();
                        displayComingSoon(currentReportType);
                        return;
                    }

                    $.ajax({
                        type: "POST",
                        url: url,
                        data: data,
                        dataType: 'json',
                        success: function(response) {
                            $('#result_area').show();
                            rawDataForExport = response; // Store full response for export

                            switch (currentReportType) {
                                case 'income_payment':
                                    displayIncomePayment(response);
                                    break;
                                case 'income_lost_ticket':
                                    displayLostTicketTable(response);
                                    break;
                                default:
                                    displayComingSoon(currentReportType);
                                    break;
                            }

                            // Enable export button if data is valid
                            if (rawDataForExport && rawDataForExport.data && Array.isArray(
                                    rawDataForExport.data) && rawDataForExport.data.length > 0) {
                                $('#btn_export').prop('disabled', false);
                            }
                        },
                        error: function(xhr) {
                            alert('Gagal memuat data. Silakan cek konsol untuk detailnya.');
                            console.error("Error:", xhr.responseText);
                        },
                        complete: function() {
                            $('.loading').css("display", "none");
                        }
                    });
                });

                function formatNumber(num) {
                    return Number(num || 0).toLocaleString('id-ID');
                }

                function displayIncomePayment(response) {
                    $('#table_income_payment_wrapper').show();
                    $('#table_lost_ticket_wrapper').hide();
                    $('#json_output_wrapper').hide();

                    const tableBody = $('#table-body-member');
                    const tableFoot = $('#table-foot-member');
                    tableBody.empty();
                    tableFoot.empty();

                    if (response && response.data && Array.isArray(response.data) && response.data.length > 0) {

                        const summaryObject = response.data.find(item => item.summaryTotal);
                        const detailObject = response.data.find(item => item.DetailTransaction);
                        const summaryLastMonthObject = response.data.find(item => item
                            .summaryTotalLast); // Find last month data

                        if (summaryObject && summaryObject.summaryTotal && detailObject && Array.isArray(detailObject
                                .DetailTransaction)) {

                            const detailTransactions = detailObject.DetailTransaction;
                            const summaryTotal = summaryObject.summaryTotal;

                            if (detailTransactions.length === 0) {
                                tableBody.append(
                                    '<tr><td colspan="12" class="text-center">Tidak ada data transaksi untuk periode yang dipilih.</td></tr>'
                                );
                                return;
                            }

                            detailTransactions.forEach(item => {
                                const row = `<tr>
                                    <td>${item.Tanggal ? new Date(item.Tanggal).toLocaleDateString('id-ID', { day:'numeric', month:'short', year:'2-digit'}).replace(/\./g, '') : '-'}</td>
                                    <td>${item.Hari || '-'}</td>
                                    <td>${formatNumber(item.QtyMobil)}</td>
                                    <td>${formatNumber(item.IncMobil)}</td>
                                    <td>${formatNumber(item.QtyMotor)}</td>
                                    <td>${formatNumber(item.IncMotor)}</td>
                                    <td>${formatNumber(item.QtyBox)}</td>
                                    <td>${formatNumber(item.IncBox)}</td>
                                    <td>${formatNumber(item.TotalQty)}</td>
                                    <td>${formatNumber(item.TotalIncome)}</td>
                                    <td>${formatNumber(item.Mobil_Box)}</td>
                                    <td>${formatNumber(item.Motor)}</td>
                                </tr>`;
                                tableBody.append(row);
                            });

                            // Current month total
                            const summaryMobilBoxKey = Object.keys(summaryTotal).find(k => k.startsWith('Total') && k
                                .endsWith('Mobil_Box')) || '';
                            const summaryMotorKey = Object.keys(summaryTotal).find(k => k.startsWith('Total') && k
                                .endsWith('Motor') && k !== 'TotalIncMotor' && k !== 'TotalQtyMotor') || '';
                            const totalQty = summaryTotal.TotalQty || 0;
                            const totalIncome = summaryTotal.TotalInc || 0;

                            const footerRowTotal = `<tr style="font-weight: bold;">
                                <td colspan="2">Total</td>
                                <td>${formatNumber(summaryTotal.TotalQtyMobil)}</td>
                                <td>${formatNumber(summaryTotal.TotalIncMobil)}</td>
                                <td>${formatNumber(summaryTotal.TotalQtyMotor)}</td>
                                <td>${formatNumber(summaryTotal.TotalIncMotor)}</td>
                                <td>${formatNumber(summaryTotal.TotalQtyTruck)}</td>
                                <td>${formatNumber(summaryTotal.TotalIncTruck)}</td>
                                <td>${formatNumber(totalQty)}</td>
                                <td>${formatNumber(totalIncome)}</td>
                                <td>${formatNumber(summaryTotal[summaryMobilBoxKey])}</td>
                                <td>${formatNumber(summaryTotal[summaryMotorKey])}</td>
                            </tr>`;
                            tableFoot.append(footerRowTotal);

                            // Last month total
                            if (summaryLastMonthObject && summaryLastMonthObject.summaryTotalLast) {
                                const summaryTotalLast = summaryLastMonthObject.summaryTotalLast;
                                const footerRowLastMonth = `<tr style="font-weight: bold;">
                                    <td colspan="2">Bulan Lalu</td>
                                    <td>${formatNumber(summaryTotalLast.TotalQtyMobil)}</td>
                                    <td>${formatNumber(summaryTotalLast.TotalIncMobil)}</td>
                                    <td>${formatNumber(summaryTotalLast.TotalQtyMotor)}</td>
                                    <td>${formatNumber(summaryTotalLast.TotalIncMotor)}</td>
                                    <td>${formatNumber(summaryTotalLast.TotalQtyTruck)}</td>
                                    <td>${formatNumber(summaryTotalLast.TotalIncTruck)}</td>
                                    <td>${formatNumber(summaryTotalLast.TotalQty)}</td>
                                    <td>${formatNumber(summaryTotalLast.TotalInc)}</td>
                                    <td>${formatNumber(summaryTotalLast.TotalMobil_Box)}</td>
                                    <td>${formatNumber(summaryTotalLast.TotalMotor)}</td>
                                </tr>`;
                                tableFoot.append(footerRowLastMonth);
                            }

                        } else {
                            tableBody.append(
                                '<tr><td colspan="12" class="text-center">Struktur data dari API tidak sesuai.</td></tr>'
                            );
                        }
                    } else {
                        tableBody.append(
                            '<tr><td colspan="12" class="text-center">Data tidak ditemukan atau respons API kosong.</td></tr>'
                        );
                    }
                }


                function displayLostTicketTable(response) {
                    $('#table_lost_ticket_wrapper').show();
                    $('#table_income_payment_wrapper').hide();
                    $('#json_output_wrapper').hide();

                    const tableBody = $('#table-body-lost-ticket');
                    const tableFoot = $('#table-foot-lost-ticket');
                    tableBody.empty();
                    tableFoot.empty();

                    if (response && response.data && response.data.length > 1 && response.data[1].DetailTransaction) {
                        const details = response.data[1].DetailTransaction;
                        const summary = response.data[0].summaryTotal;

                        details.forEach(item => {
                            const grandTotalQty = (item.QtyMobilQris || 0) + (item.QtyMobilFlazz || 0) + (item
                                    .QtyMobilEmoney || 0) + (item.QtyMobilBrizzi || 0) + (item
                                    .QtyMobilTapcash || 0) +
                                (item.QtyMotorQris || 0) + (item.QtyMotorFlazz || 0) + (item.QtyMotorEmoney ||
                                    0) + (item.QtyMotorBrizzi || 0) + (item.QtyMotorTapcash || 0);
                            const grandTotalInc = (item.IncMobilQris || 0) + (item.IncMobilFlazz || 0) + (item
                                    .IncMobilEmoney || 0) + (item.IncMobilBrizzi || 0) + (item
                                    .IncMobilTapcash || 0) +
                                (item.IncMotorQris || 0) + (item.IncMotorFlazz || 0) + (item.IncMotorEmoney ||
                                    0) + (item.IncMotorBrizzi || 0) + (item.IncMotorTapcash || 0);

                            const totalQrisQty = (item.QtyMobilQris || 0) + (item.QtyMotorQris || 0);
                            const totalQrisInc = (item.IncMobilQris || 0) + (item.IncMotorQris || 0);
                            const totalFlazzQty = (item.QtyMobilFlazz || 0) + (item.QtyMotorFlazz || 0);
                            const totalFlazzInc = (item.IncMobilFlazz || 0) + (item.IncMotorFlazz || 0);
                            const totalEmoneyQty = (item.QtyMobilEmoney || 0) + (item.QtyMotorEmoney || 0);
                            const totalEmoneyInc = (item.IncMobilEmoney || 0) + (item.IncMotorEmoney || 0);
                            const totalBrizziQty = (item.QtyMobilBrizzi || 0) + (item.QtyMotorBrizzi || 0);
                            const totalBrizziInc = (item.IncMobilBrizzi || 0) + (item.IncMotorBrizzi || 0);
                            const totalTapcashQty = (item.QtyMobilTapcash || 0) + (item.QtyMotorTapcash || 0);
                            const totalTapcashInc = (item.IncMobilTapcash || 0) + (item.IncMotorTapcash || 0);


                            const row = `<tr>
                                <td>${item.Tanggal ? new Date(item.Tanggal).toLocaleDateString('id-ID', { day:'numeric', month:'short', year:'2-digit'}).replace(/\./g, '') : '-'}</td>
                                <td>${item.Hari || '-'}</td>
                                <!-- Mobil -->
                                <td>${formatNumber(item.QtyMobilQris)}</td><td>${formatNumber(item.IncMobilQris)}</td>
                                <td>${formatNumber(item.QtyMobilFlazz)}</td><td>${formatNumber(item.IncMobilFlazz)}</td>
                                <td>${formatNumber(item.QtyMobilEmoney)}</td><td>${formatNumber(item.IncMobilEmoney)}</td>
                                <td>${formatNumber(item.QtyMobilBrizzi)}</td><td>${formatNumber(item.IncMobilBrizzi)}</td>
                                <td>${formatNumber(item.QtyMobilTapcash)}</td><td>${formatNumber(item.IncMobilTapcash)}</td>
                                <!-- Motor -->
                                <td>${formatNumber(item.QtyMotorQris)}</td><td>${formatNumber(item.IncMotorQris)}</td>
                                <td>${formatNumber(item.QtyMotorFlazz)}</td><td>${formatNumber(item.IncMotorFlazz)}</td>
                                <td>${formatNumber(item.QtyMotorEmoney)}</td><td>${formatNumber(item.IncMotorEmoney)}</td>
                                <td>${formatNumber(item.QtyMotorBrizzi)}</td><td>${formatNumber(item.IncMotorBrizzi)}</td>
                                <td>${formatNumber(item.QtyMotorTapcash)}</td><td>${formatNumber(item.IncMotorTapcash)}</td>
                                <!-- Box (Placeholder) -->
                                <td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                                <!-- Total -->
                                <td>${formatNumber(totalQrisQty)}</td><td>${formatNumber(totalQrisInc)}</td>
                                <td>${formatNumber(totalFlazzQty)}</td><td>${formatNumber(totalFlazzInc)}</td>
                                <td>${formatNumber(totalEmoneyQty)}</td><td>${formatNumber(totalEmoneyInc)}</td>
                                <td>${formatNumber(totalBrizziQty)}</td><td>${formatNumber(totalBrizziInc)}</td>
                                <td>${formatNumber(totalTapcashQty)}</td><td>${formatNumber(totalTapcashInc)}</td>
                                <!-- Grand Total -->
                                <td style="font-weight:bold;">${formatNumber(grandTotalQty)}</td>
                                <td style="font-weight:bold;">${formatNumber(grandTotalInc)}</td>
                            </tr>`;
                            tableBody.append(row);
                        });

                        if (summary) {
                            const grandTotalQty = (summary.TotalQtyMobilQris || 0) + (summary.TotalQtyMobilFlazz || 0) +
                                (summary.TotalQtyMobilEmoney || 0) + (summary.TotalQtyMobilBrizzi || 0) + (summary
                                    .TotalQtyMobilTapcash || 0) +
                                (summary.TotalQtyMotorQris || 0) + (summary.TotalQtyMotorFlazz || 0) + (summary
                                    .TotalQtyMotorEmoney || 0) + (summary.TotalQtyMotorBrizzi || 0) + (summary
                                    .TotalQtyMotorTapcash || 0);
                            const grandTotalInc = (summary.TotalIncMobilQris || 0) + (summary.TotalIncMobilFlazz || 0) +
                                (summary.TotalIncMobilEmoney || 0) + (summary.TotalIncMobilBrizzi || 0) + (summary
                                    .TotalIncMobilTapcash || 0) +
                                (summary.TotalIncMotorQris || 0) + (summary.TotalIncMotorFlazz || 0) + (summary
                                    .TotalIncMotorEmoney || 0) + (summary.TotalIncMotorBrizzi || 0) + (summary
                                    .TotalIncMotorTapcash || 0);

                            const totalQrisQty = (summary.TotalQtyMobilQris || 0) + (summary.TotalQtyMotorQris || 0);
                            const totalQrisInc = (summary.TotalIncMobilQris || 0) + (summary.TotalIncMotorQris || 0);
                            const totalFlazzQty = (summary.TotalQtyMobilFlazz || 0) + (summary.TotalQtyMotorFlazz || 0);
                            const totalFlazzInc = (summary.TotalIncMobilFlazz || 0) + (summary.TotalIncMotorFlazz || 0);
                            const totalEmoneyQty = (summary.TotalQtyMobilEmoney || 0) + (summary.TotalQtyMotorEmoney ||
                                0);
                            const totalEmoneyInc = (summary.TotalIncMobilEmoney || 0) + (summary.TotalIncMotorEmoney ||
                                0);
                            const totalBrizziQty = (summary.TotalQtyMobilBrizzi || 0) + (summary.TotalQtyMotorBrizzi ||
                                0);
                            const totalBrizziInc = (summary.TotalIncMobilBrizzi || 0) + (summary.TotalIncMotorBrizzi ||
                                0);
                            const totalTapcashQty = (summary.TotalQtyMobilTapcash || 0) + (summary
                                .TotalQtyMotorTapcash || 0);
                            const totalTapcashInc = (summary.TotalIncMobilTapcash || 0) + (summary
                                .TotalIncMotorTapcash || 0);

                            const footerRow = `<tr style="font-weight: bold;">
                                <td colspan="2">Total</td>
                                <!-- Mobil -->
                                <td>${formatNumber(summary.TotalQtyMobilQris)}</td><td>${formatNumber(summary.TotalIncMobilQris)}</td>
                                <td>${formatNumber(summary.TotalQtyMobilFlazz)}</td><td>${formatNumber(summary.TotalIncMobilFlazz)}</td>
                                <td>${formatNumber(summary.TotalQtyMobilEmoney)}</td><td>${formatNumber(summary.TotalIncMobilEmoney)}</td>
                                <td>${formatNumber(summary.TotalQtyMobilBrizzi)}</td><td>${formatNumber(summary.TotalIncMobilBrizzi)}</td>
                                <td>${formatNumber(summary.TotalQtyMobilTapcash)}</td><td>${formatNumber(summary.TotalIncMobilTapcash)}</td>
                                <!-- Motor -->
                                <td>${formatNumber(summary.TotalQtyMotorQris)}</td><td>${formatNumber(summary.TotalIncMotorQris)}</td>
                                <td>${formatNumber(summary.TotalQtyMotorFlazz)}</td><td>${formatNumber(summary.TotalIncMotorFlazz)}</td>
                                <td>${formatNumber(summary.TotalQtyMotorEmoney)}</td><td>${formatNumber(summary.TotalIncMotorEmoney)}</td>
                                <td>${formatNumber(summary.TotalQtyMotorBrizzi)}</td><td>${formatNumber(summary.TotalIncMotorBrizzi)}</td>
                                <td>${formatNumber(summary.TotalQtyMotorTapcash)}</td><td>${formatNumber(summary.TotalIncMotorTapcash)}</td>
                                <!-- Box (Placeholder) -->
                                <td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                                <!-- Total -->
                                <td>${formatNumber(totalQrisQty)}</td><td>${formatNumber(totalQrisInc)}</td>
                                <td>${formatNumber(totalFlazzQty)}</td><td>${formatNumber(totalFlazzInc)}</td>
                                <td>${formatNumber(totalEmoneyQty)}</td><td>${formatNumber(totalEmoneyInc)}</td>
                                <td>${formatNumber(totalBrizziQty)}</td><td>${formatNumber(totalBrizziInc)}</td>
                                <td>${formatNumber(totalTapcashQty)}</td><td>${formatNumber(totalTapcashInc)}</td>
                                <!-- Grand Total -->
                                <td>${formatNumber(grandTotalQty)}</td>
                                <td>${formatNumber(grandTotalInc)}</td>
                            </tr>`;
                            tableFoot.append(footerRow);
                        }
                    } else {
                        tableBody.append('<tr><td colspan="44" class="text-center">Data tidak ditemukan.</td></tr>');
                    }
                }


                function displayComingSoon(reportType) {
                    $('#json_output_wrapper').show();
                    $('#table_income_payment_wrapper').hide();
                    $('#table_lost_ticket_wrapper').hide();
                    $('#json_output').text(`Report type "${reportType}" is not yet implemented.`);
                }

                // =================================================================
                // START: PERBAIKAN FUNGSI EKSPOR EXCEL INCOME PAYMENT
                // =================================================================
                $('#btn_export').on('click', function() {
                    if (!rawDataForExport || !rawDataForExport.data) {
                        alert("Tidak ada data untuk diekspor.");
                        return;
                    }

                    if (currentReportType === 'income_payment') {
                        const summaryObject = rawDataForExport.data.find(item => item.summaryTotal);
                        const detailObject = rawDataForExport.data.find(item => item.DetailTransaction);
                        const summaryLastMonthObject = rawDataForExport.data.find(item => item
                            .summaryTotalLast);

                        if (!summaryObject || !detailObject || !Array.isArray(detailObject.DetailTransaction)) {
                            alert("Struktur data untuk ekspor tidak valid atau tidak lengkap.");
                            return;
                        }

                        const detailTransactions = detailObject.DetailTransaction;
                        const summaryTotal = summaryObject.summaryTotal;

                        const wb = XLSX.utils.book_new();
                        const headers = [
                            ["Tgl", "Hari", "Mobil", null, "Motor", null, "Box", null, "Total", null, $(
                                '#th-mobil-box').text(), $('#th-motor').text()],
                            [null, null, "Qty", "Inc", "Qty", "Inc", "Qty", "Inc", "Qty", "Inc", null, null]
                        ];

                        const bodyData = detailTransactions.map(item => [
                            item.Tanggal ? new Date(item.Tanggal) : null, item.Hari || null,
                            Number(item.QtyMobil || 0), Number(item.IncMobil || 0),
                            Number(item.QtyMotor || 0), Number(item.IncMotor || 0),
                            Number(item.QtyBox || 0), Number(item.IncBox || 0),
                            Number(item.TotalQty || 0), Number(item.TotalIncome || 0),
                            Number(item.Mobil_Box || 0), Number(item.Motor || 0)
                        ]);

                        const summaryMobilBoxKey = Object.keys(summaryTotal).find(k => k.startsWith('Total') &&
                            k.endsWith('Mobil_Box')) || '';
                        const summaryMotorKey = Object.keys(summaryTotal).find(k => k.startsWith('Total') && k
                            .endsWith('Motor') && k !== 'TotalIncMotor' && k !== 'TotalQtyMotor') || '';

                        const footerData = [
                            ["Total", null,
                                Number(summaryTotal.TotalQtyMobil || 0), Number(summaryTotal
                                    .TotalIncMobil || 0),
                                Number(summaryTotal.TotalQtyMotor || 0), Number(summaryTotal
                                    .TotalIncMotor || 0),
                                Number(summaryTotal.TotalQtyTruck || 0), Number(summaryTotal
                                    .TotalIncTruck || 0),
                                Number(summaryTotal.TotalQty || 0), Number(summaryTotal.TotalInc || 0),
                                Number(summaryTotal[summaryMobilBoxKey] || 0), Number(summaryTotal[
                                    summaryMotorKey] || 0)
                            ]
                        ];

                        if (summaryLastMonthObject && summaryLastMonthObject.summaryTotalLast) {
                            const summaryTotalLast = summaryLastMonthObject.summaryTotalLast;
                            const lastMonthRow = [
                                `Bulan Lalu`, null,
                                Number(summaryTotalLast.TotalQtyMobil || 0),
                                Number(summaryTotalLast.TotalIncMobil || 0),
                                Number(summaryTotalLast.TotalQtyMotor || 0),
                                Number(summaryTotalLast.TotalIncMotor || 0),
                                Number(summaryTotalLast.TotalQtyTruck || 0),
                                Number(summaryTotalLast.TotalIncTruck || 0),
                                Number(summaryTotalLast.TotalQty || 0),
                                Number(summaryTotalLast.TotalInc || 0),
                                Number(summaryTotalLast.TotalMobil_Box || 0),
                                Number(summaryTotalLast.TotalMotor || 0)
                            ];
                            footerData.push(lastMonthRow);
                        }

                        const finalData = headers.concat(bodyData, footerData);
                        const ws = XLSX.utils.aoa_to_sheet(finalData);
                        ws['!cols'] = finalData[0].map((_, i) => {
                            let maxLength = 5;
                            for (const row of finalData) {
                                let cell = row[i];
                                if (cell === null || cell === undefined) continue;
                                let cellLength = (cell instanceof Date) ? cell.toLocaleDateString(
                                    'id-ID').length : cell.toString().length;
                                maxLength = Math.max(maxLength, cellLength);
                            }
                            return {
                                wch: maxLength + 2
                            };
                        });

                        const merges = [{
                                s: {
                                    r: 0,
                                    c: 0
                                },
                                e: {
                                    r: 1,
                                    c: 0
                                }
                            },
                            {
                                s: {
                                    r: 0,
                                    c: 1
                                },
                                e: {
                                    r: 1,
                                    c: 1
                                }
                            },
                            {
                                s: {
                                    r: 0,
                                    c: 2
                                },
                                e: {
                                    r: 0,
                                    c: 3
                                }
                            },
                            {
                                s: {
                                    r: 0,
                                    c: 4
                                },
                                e: {
                                    r: 0,
                                    c: 5
                                }
                            },
                            {
                                s: {
                                    r: 0,
                                    c: 6
                                },
                                e: {
                                    r: 0,
                                    c: 7
                                }
                            },
                            {
                                s: {
                                    r: 0,
                                    c: 8
                                },
                                e: {
                                    r: 0,
                                    c: 9
                                }
                            },
                            {
                                s: {
                                    r: 0,
                                    c: 10
                                },
                                e: {
                                    r: 1,
                                    c: 10
                                }
                            },
                            {
                                s: {
                                    r: 0,
                                    c: 11
                                },
                                e: {
                                    r: 1,
                                    c: 11
                                }
                            },
                            {
                                s: {
                                    r: headers.length + bodyData.length,
                                    c: 0
                                },
                                e: {
                                    r: headers.length + bodyData.length,
                                    c: 1
                                }
                            }
                        ];

                        if (summaryLastMonthObject && summaryLastMonthObject.summaryTotalLast) {
                            merges.push({
                                s: {
                                    r: headers.length + bodyData.length + 1,
                                    c: 0
                                },
                                e: {
                                    r: headers.length + bodyData.length + 1,
                                    c: 1
                                }
                            });
                        }
                        ws['!merges'] = merges;

                        for (let R = 2; R < finalData.length; ++R) {
                            const dateCellRef = XLSX.utils.encode_cell({
                                r: R,
                                c: 0
                            });
                            if (ws[dateCellRef] && ws[dateCellRef].v instanceof Date) {
                                ws[dateCellRef].t = 'd';
                                ws[dateCellRef].z = 'dd/mm/yyyy';
                            }
                            for (let C = 2; C <= 11; ++C) {
                                const numCellRef = XLSX.utils.encode_cell({
                                    r: R,
                                    c: C
                                });
                                if (ws[numCellRef] && typeof ws[numCellRef].v === 'number') {
                                    ws[numCellRef].t = 'n';
                                    ws[numCellRef].z = '#,##0';
                                }
                            }
                        }
                        XLSX.utils.book_append_sheet(wb, ws, "Income Payment Report");
                        const payment_method_text = $('#payment_method').find('option:selected').text().replace(
                            /\s/g, '_');
                        XLSX.writeFile(wb,
                            `Income_Payment_${payment_method_text}_${startDate}_to_${endDate}.xlsx`);

                    } else if (currentReportType === 'income_lost_ticket') {
                        const wb = XLSX.utils.book_new();
                        const ws_name = "Income Lost Ticket";

                        const headers = [
                            ["Tgl", "Hari", "Mobil", ...Array(9).fill(null), "Motor", ...Array(9).fill(
                                    null), "Box", ...Array(9).fill(null), "Total", ...Array(9).fill(null),
                                "Grand Total", null
                            ],
                            [null, null, "QRIS", null, "Flazz", null, "Emoney", null, "Brizzi", null,
                                "Tapcash", null, "QRIS", null, "Flazz", null, "Emoney", null, "Brizzi",
                                null, "Tapcash", null, "QRIS", null, "Flazz", null, "Emoney", null,
                                "Brizzi", null, "Tapcash", null, "QRIS", null, "Flazz", null, "Emoney",
                                null, "Brizzi", null, "Tapcash", null, null, null
                            ],
                            [null, null, "Qty", "Inc", "Qty", "Inc", "Qty", "Inc", "Qty", "Inc", "Qty",
                                "Inc", "Qty", "Inc", "Qty", "Inc", "Qty", "Inc", "Qty", "Inc", "Qty", "Inc",
                                "Qty", "Inc", "Qty", "Inc", "Qty", "Inc", "Qty", "Inc", "Qty", "Inc", "Qty",
                                "Inc", "Qty", "Inc", "Qty", "Inc", "Qty", "Inc", "Qty", "Inc", "Qty", "Inc"
                            ]
                        ];

                        const details = rawDataForExport.data[1].DetailTransaction;
                        const summary = rawDataForExport.data[0].summaryTotal;

                        const bodyData = details.map(item => {
                            const grandTotalQty = (item.QtyMobilQris || 0) + (item.QtyMobilFlazz || 0) +
                                (item.QtyMobilEmoney || 0) + (item.QtyMobilBrizzi || 0) + (item
                                    .QtyMobilTapcash || 0) +
                                (item.QtyMotorQris || 0) + (item.QtyMotorFlazz || 0) + (item
                                    .QtyMotorEmoney || 0) + (item.QtyMotorBrizzi || 0) + (item
                                    .QtyMotorTapcash || 0);
                            const grandTotalInc = (item.IncMobilQris || 0) + (item.IncMobilFlazz || 0) +
                                (item.IncMobilEmoney || 0) + (item.IncMobilBrizzi || 0) + (item
                                    .IncMobilTapcash || 0) +
                                (item.IncMotorQris || 0) + (item.IncMotorFlazz || 0) + (item
                                    .IncMotorEmoney || 0) + (item.IncMotorBrizzi || 0) + (item
                                    .IncMotorTapcash || 0);
                            const totalQrisQty = (item.QtyMobilQris || 0) + (item.QtyMotorQris || 0);
                            const totalQrisInc = (item.IncMobilQris || 0) + (item.IncMotorQris || 0);
                            const totalFlazzQty = (item.QtyMobilFlazz || 0) + (item.QtyMotorFlazz || 0);
                            const totalFlazzInc = (item.IncMobilFlazz || 0) + (item.IncMotorFlazz || 0);
                            const totalEmoneyQty = (item.QtyMobilEmoney || 0) + (item.QtyMotorEmoney ||
                                0);
                            const totalEmoneyInc = (item.IncMobilEmoney || 0) + (item.IncMotorEmoney ||
                                0);
                            const totalBrizziQty = (item.QtyMobilBrizzi || 0) + (item.QtyMotorBrizzi ||
                                0);
                            const totalBrizziInc = (item.IncMobilBrizzi || 0) + (item.IncMotorBrizzi ||
                                0);
                            const totalTapcashQty = (item.QtyMobilTapcash || 0) + (item
                                .QtyMotorTapcash || 0);
                            const totalTapcashInc = (item.IncMobilTapcash || 0) + (item
                                .IncMotorTapcash || 0);
                            return [
                                item.Tanggal ? new Date(item.Tanggal) : null, item.Hari,
                                item.QtyMobilQris, item.IncMobilQris, item.QtyMobilFlazz, item
                                .IncMobilFlazz, item.QtyMobilEmoney, item.IncMobilEmoney, item
                                .QtyMobilBrizzi, item.IncMobilBrizzi, item.QtyMobilTapcash, item
                                .IncMobilTapcash,
                                item.QtyMotorQris, item.IncMotorQris, item.QtyMotorFlazz, item
                                .IncMotorFlazz, item.QtyMotorEmoney, item.IncMotorEmoney, item
                                .QtyMotorBrizzi, item.IncMotorBrizzi, item.QtyMotorTapcash, item
                                .IncMotorTapcash,
                                0, 0, 0, 0, 0, 0, 0, 0, 0, 0, // Box Placeholders
                                totalQrisQty, totalQrisInc, totalFlazzQty, totalFlazzInc,
                                totalEmoneyQty, totalEmoneyInc, totalBrizziQty, totalBrizziInc,
                                totalTapcashQty, totalTapcashInc,
                                grandTotalQty, grandTotalInc
                            ];
                        });

                        const grandTotalQtySummary = (summary.TotalQtyMobilQris || 0) + (summary
                                .TotalQtyMobilFlazz || 0) + (summary.TotalQtyMobilEmoney || 0) + (summary
                                .TotalQtyMobilBrizzi || 0) + (summary.TotalQtyMobilTapcash || 0) +
                            (summary.TotalQtyMotorQris || 0) + (summary.TotalQtyMotorFlazz || 0) + (summary
                                .TotalQtyMotorEmoney || 0) + (summary.TotalQtyMotorBrizzi || 0) + (summary
                                .TotalQtyMotorTapcash || 0);
                        const grandTotalIncSummary = (summary.TotalIncMobilQris || 0) + (summary
                                .TotalIncMobilFlazz || 0) + (summary.TotalIncMobilEmoney || 0) + (summary
                                .TotalIncMobilBrizzi || 0) + (summary.TotalIncMobilTapcash || 0) +
                            (summary.TotalIncMotorQris || 0) + (summary.TotalIncMotorFlazz || 0) + (summary
                                .TotalIncMotorEmoney || 0) + (summary.TotalIncMotorBrizzi || 0) + (summary
                                .TotalIncMotorTapcash || 0);
                        const totalQrisQtySummary = (summary.TotalQtyMobilQris || 0) + (summary
                            .TotalQtyMotorQris || 0);
                        const totalQrisIncSummary = (summary.TotalIncMobilQris || 0) + (summary
                            .TotalIncMotorQris || 0);
                        const totalFlazzQtySummary = (summary.TotalQtyMobilFlazz || 0) + (summary
                            .TotalQtyMotorFlazz || 0);
                        const totalFlazzIncSummary = (summary.TotalIncMobilFlazz || 0) + (summary
                            .TotalIncMotorFlazz || 0);
                        const totalEmoneyQtySummary = (summary.TotalQtyMobilEmoney || 0) + (summary
                            .TotalQtyMotorEmoney || 0);
                        const totalEmoneyIncSummary = (summary.TotalIncMobilEmoney || 0) + (summary
                            .TotalIncMotorEmoney || 0);
                        const totalBrizziQtySummary = (summary.TotalQtyMobilBrizzi || 0) + (summary
                            .TotalQtyMotorBrizzi || 0);
                        const totalBrizziIncSummary = (summary.TotalIncMobilBrizzi || 0) + (summary
                            .TotalIncMotorBrizzi || 0);
                        const totalTapcashQtySummary = (summary.TotalQtyMobilTapcash || 0) + (summary
                            .TotalQtyMotorTapcash || 0);
                        const totalTapcashIncSummary = (summary.TotalIncMobilTapcash || 0) + (summary
                            .TotalIncMotorTapcash || 0);

                        const footerData = [
                            ["Total", null,
                                summary.TotalQtyMobilQris, summary.TotalIncMobilQris, summary
                                .TotalQtyMobilFlazz, summary.TotalIncMobilFlazz, summary
                                .TotalQtyMobilEmoney, summary.TotalIncMobilEmoney, summary
                                .TotalQtyMobilBrizzi, summary.TotalIncMobilBrizzi, summary
                                .TotalQtyMobilTapcash, summary.TotalIncMobilTapcash,
                                summary.TotalQtyMotorQris, summary.TotalIncMotorQris, summary
                                .TotalQtyMotorFlazz, summary.TotalIncMotorFlazz, summary
                                .TotalQtyMotorEmoney, summary.TotalIncMotorEmoney, summary
                                .TotalQtyMotorBrizzi, summary.TotalIncMotorBrizzi, summary
                                .TotalQtyMotorTapcash, summary.TotalIncMotorTapcash,
                                0, 0, 0, 0, 0, 0, 0, 0, 0, 0, // Box Placeholders
                                totalQrisQtySummary, totalQrisIncSummary, totalFlazzQtySummary,
                                totalFlazzIncSummary, totalEmoneyQtySummary, totalEmoneyIncSummary,
                                totalBrizziQtySummary, totalBrizziIncSummary, totalTapcashQtySummary,
                                totalTapcashIncSummary,
                                grandTotalQtySummary, grandTotalIncSummary
                            ]
                        ];

                        const finalData = headers.concat(bodyData, footerData);
                        const ws = XLSX.utils.aoa_to_sheet(finalData);

                        ws['!merges'] = [
                            // Row 1 Merges
                            {
                                s: {
                                    r: 0,
                                    c: 0
                                },
                                e: {
                                    r: 2,
                                    c: 0
                                }
                            }, // Tgl
                            {
                                s: {
                                    r: 0,
                                    c: 1
                                },
                                e: {
                                    r: 2,
                                    c: 1
                                }
                            }, // Hari
                            {
                                s: {
                                    r: 0,
                                    c: 2
                                },
                                e: {
                                    r: 0,
                                    c: 11
                                }
                            }, // Mobil
                            {
                                s: {
                                    r: 0,
                                    c: 12
                                },
                                e: {
                                    r: 0,
                                    c: 21
                                }
                            }, // Motor
                            {
                                s: {
                                    r: 0,
                                    c: 22
                                },
                                e: {
                                    r: 0,
                                    c: 31
                                }
                            }, // Box
                            {
                                s: {
                                    r: 0,
                                    c: 32
                                },
                                e: {
                                    r: 0,
                                    c: 41
                                }
                            }, // Total
                            {
                                s: {
                                    r: 0,
                                    c: 42
                                },
                                e: {
                                    r: 1,
                                    c: 43
                                }
                            }, // Grand Total
                            // Row 2 Merges
                            {
                                s: {
                                    r: 1,
                                    c: 2
                                },
                                e: {
                                    r: 1,
                                    c: 3
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 4
                                },
                                e: {
                                    r: 1,
                                    c: 5
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 6
                                },
                                e: {
                                    r: 1,
                                    c: 7
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 8
                                },
                                e: {
                                    r: 1,
                                    c: 9
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 10
                                },
                                e: {
                                    r: 1,
                                    c: 11
                                }
                            },
                            {
                                s: {
                                    r: 1,
                                    c: 12
                                },
                                e: {
                                    r: 1,
                                    c: 13
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 14
                                },
                                e: {
                                    r: 1,
                                    c: 15
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 16
                                },
                                e: {
                                    r: 1,
                                    c: 17
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 18
                                },
                                e: {
                                    r: 1,
                                    c: 19
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 20
                                },
                                e: {
                                    r: 1,
                                    c: 21
                                }
                            },
                            {
                                s: {
                                    r: 1,
                                    c: 22
                                },
                                e: {
                                    r: 1,
                                    c: 23
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 24
                                },
                                e: {
                                    r: 1,
                                    c: 25
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 26
                                },
                                e: {
                                    r: 1,
                                    c: 27
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 28
                                },
                                e: {
                                    r: 1,
                                    c: 29
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 30
                                },
                                e: {
                                    r: 1,
                                    c: 31
                                }
                            },
                            {
                                s: {
                                    r: 1,
                                    c: 32
                                },
                                e: {
                                    r: 1,
                                    c: 33
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 34
                                },
                                e: {
                                    r: 1,
                                    c: 35
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 36
                                },
                                e: {
                                    r: 1,
                                    c: 37
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 38
                                },
                                e: {
                                    r: 1,
                                    c: 39
                                }
                            }, {
                                s: {
                                    r: 1,
                                    c: 40
                                },
                                e: {
                                    r: 1,
                                    c: 41
                                }
                            },
                            // Footer Merge
                            {
                                s: {
                                    r: headers.length + bodyData.length,
                                    c: 0
                                },
                                e: {
                                    r: headers.length + bodyData.length,
                                    c: 1
                                }
                            }
                        ];

                        ws['!cols'] = Array(44).fill({
                            wch: 10
                        });


                        XLSX.utils.book_append_sheet(wb, ws, ws_name);
                        XLSX.writeFile(wb, `Income_Lost_Ticket_${startDate}_to_${endDate}.xlsx`);
                    } else {
                        alert("Tipe laporan ini tidak didukung untuk ekspor.");
                    }
                });
                // =================================================================
                // END: PERBAIKAN FUNGSI EKSPOR EXCEL INCOME PAYMENT
                // =================================================================
            });
        </script>
    </body>

    </html>
@endsection

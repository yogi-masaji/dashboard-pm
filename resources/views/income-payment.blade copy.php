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
            /* Lighter background for better contrast */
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



        /* FIX: z-index for easepick to appear above other elements */
        .easepick-wrapper {
            z-index: 1060;
            /* Higher than Bootstrap's default modal z-index (1050) */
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
                                    <option value="rekap_income">Rekap Income</option>
                                    <option value="igh">IGH</option>
                                    <option value="income">Income</option>
                                    <option value="income_payment" selected>Income Payment</option>
                                    <option value="income_lost_ticket">Income Lost Ticket</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Date Range</label>
                                <input id="datepicker" class="form-control" />
                            </div>
                            <div class="col-md-4 form-group" id="payment_method_div">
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
                                    <th rowspan="2" id="th-mobil-box" class="text-center">Payment Mobil + box</th>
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

                    <div id="lost_ticket_json_wrapper" style="display: none;">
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

            // Initialize easepick
            const picker = new easepick.create({
                element: document.getElementById('datepicker'),
                css: [
                    'https://cdn.jsdelivr.net/npm/@easepick/bundle@1.2.1/dist/index.css',
                ],
                plugins: ['RangePlugin'],
                RangePlugin: {
                    autoApply: true // Automatically apply the range when two dates are selected
                },
                setup(picker) {
                    picker.on('select', (e) => {
                        const {
                            start,
                            end
                        } = e.detail;
                        // Format date to YYYY-MM-DD for backend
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

            // Show/hide the payment method dropdown
            $('#income_type').on('change', function() {
                if ($(this).val() === 'income_payment') {
                    $('#payment_method_div').show();
                } else {
                    $('#payment_method_div').hide();
                }
            }).trigger('change');

            // Handle form submission
            $('#formPicker').on('submit', function(e) {
                e.preventDefault();

                if (!startDate || !endDate) {
                    alert('Mohon pilih rentang tanggal terlebih dahulu.');
                    return;
                }

                $('.loading').css("display", "block");
                $('#btn_export').prop('disabled', true);
                $('#result_area').hide();
                rawDataForExport = null;

                const income_type = $('#income_type').val();
                let url = '';
                let data = {
                    _token: "{{ csrf_token() }}",
                    tgl_awal: startDate, // Use variable from easepick
                    tgl_akhir: endDate // Use variable from easepick
                };

                if (income_type === 'income_payment') {
                    url = "{{ route('income.get') }}";
                    data.payment_method = $('#payment_method').val();
                    const paymentText = $('#payment_method').find('option:selected').text();
                    $('#report_title').text('Income Penggunaan ' + paymentText);
                } else {
                    url = "{{ route('income.lost.get') }}";
                    $('#report_title').text('Income Lost Ticket');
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

                $.ajax({
                    type: "POST",
                    url: url,
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        $('#result_area').show();
                        if (income_type === 'income_payment') {
                            displayIncomePayment(response);
                        } else {
                            displayLostTicketJson(response);
                        }
                        if (income_type === 'income_payment') {
                            $('#btn_export').prop('disabled', !rawDataForExport);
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

            function displayIncomePayment(response) {
                $('#table_income_payment_wrapper').show();
                $('#lost_ticket_json_wrapper').hide();
                const tableBody = $('#table-body-member');
                const tableFoot = $('#table-foot-member');
                tableBody.empty();
                tableFoot.empty();

                if (response && response.data && response.data.length > 1 && response.data[1].DetailTransaction) {
                    rawDataForExport = response.data;
                    const detailTransactions = response.data[1].DetailTransaction;
                    const summaryTotal = response.data[0].summaryTotal;

                    detailTransactions.forEach(item => {
                        const row = `<tr>
                            <td>${item.Tanggal ? new Date(item.Tanggal).toLocaleDateString('id-ID', { day:'numeric', month:'short', year:'2-digit'}).replace(/\./g, '') : '-'}</td>
                            <td>${item.Hari || '-'}</td>
                            <td>${Number(item.QtyMobil || 0).toLocaleString('id-ID')}</td>
                            <td>${Number(item.IncMobil || 0).toLocaleString('id-ID')}</td>
                            <td>${Number(item.QtyMotor || 0).toLocaleString('id-ID')}</td>
                            <td>${Number(item.IncMotor || 0).toLocaleString('id-ID')}</td>
                            <td>${Number(item.QtyBox || 0).toLocaleString('id-ID')}</td>
                            <td>${Number(item.IncBox || 0).toLocaleString('id-ID')}</td>
                            <td>${Number(item.TotalQty || 0).toLocaleString('id-ID')}</td>
                            <td>${Number(item.TotalIncome || 0).toLocaleString('id-ID')}</td>
                            <td>${Number(item.Mobil_Box || 0).toLocaleString('id-ID')}</td>
                            <td>${Number(item.Motor || 0).toLocaleString('id-ID')}</td>
                        </tr>`;
                        tableBody.append(row);
                    });

                    if (summaryTotal) {
                        const summaryMobilBoxKey = Object.keys(summaryTotal).find(k => k.startsWith('Total') && k
                            .endsWith('Mobil_Box')) || '';
                        const summaryMotorKey = Object.keys(summaryTotal).find(k => k.startsWith('Total') && k
                            .endsWith('Motor') && k !== 'TotalIncMotor' && k !== 'TotalQtyMotor') || '';
                        const totalQty = summaryTotal.TotalQty || 0;
                        const totalIncome = summaryTotal.TotalInc || 0;

                        const footerRowTotal = `<tr style="font-weight: bold;">
                            <td colspan="2">Total</td>
                            <td>${summaryTotal.TotalQtyMobil ? Number(summaryTotal.TotalQtyMobil).toLocaleString('id-ID') : '0'}</td>
                            <td>${summaryTotal.TotalIncMobil ? Number(summaryTotal.TotalIncMobil).toLocaleString('id-ID') : '0'}</td>
                            <td>${summaryTotal.TotalQtyMotor ? Number(summaryTotal.TotalQtyMotor).toLocaleString('id-ID') : '0'}</td>
                            <td>${summaryTotal.TotalIncMotor ? Number(summaryTotal.TotalIncMotor).toLocaleString('id-ID') : '0'}</td>
                            <td>${summaryTotal.TotalQtyTruck ? Number(summaryTotal.TotalQtyTruck).toLocaleString('id-ID') : '0'}</td>
                            <td>${summaryTotal.TotalIncTruck ? Number(summaryTotal.TotalIncTruck).toLocaleString('id-ID') : '0'}</td>
                            <td>${totalQty ? Number(totalQty).toLocaleString('id-ID') : '0'}</td>
                            <td>${totalIncome ? Number(totalIncome).toLocaleString('id-ID') : '0'}</td>
                            <td>${summaryTotal[summaryMobilBoxKey] ? Number(summaryTotal[summaryMobilBoxKey]).toLocaleString('id-ID') : '0'}</td>
                            <td>${summaryTotal[summaryMotorKey] ? Number(summaryTotal[summaryMotorKey]).toLocaleString('id-ID') : '0'}</td>
                        </tr>`;
                        const footerRowBulanLalu =
                            `<tr style="font-weight: bold;"><td colspan="12">Bulan Lalu</td></tr>`;
                        tableFoot.append(footerRowTotal);
                        tableFoot.append(footerRowBulanLalu);
                    }

                } else {
                    tableBody.append('<tr><td colspan="12" class="text-center">Data tidak ditemukan.</td></tr>');
                }
            }

            function displayLostTicketJson(response) {
                $('#table_income_payment_wrapper').hide();
                $('#lost_ticket_json_wrapper').show();
                $('#json_output').text(JSON.stringify(response, null, 2));
                rawDataForExport = response;
            }

            $('#btn_export').on('click', function() {
                if (!$('#table_income_payment_wrapper').is(':visible') || !rawDataForExport) {
                    alert(
                        "Tidak ada data untuk diekspor atau tipe laporan ini belum didukung untuk ekspor."
                    );
                    return;
                }
                // Export logic for Income Payment...
            });
        });
    </script>
</body>

</html>
@endsection
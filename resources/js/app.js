import './bootstrap';
import DataTable from 'datatables.net-dt';
import $ from 'jquery';
import Swal from 'sweetalert2';
import Chart from 'chart.js/auto';
// import Alpine from 'alpinejs'
// window.Alpine = Alpine
// Alpine.start()


window.Swal = Swal;
window.$ = window.jQuery = $;
window.Chart = Chart;

// Function untuk initialize chart
window.initChart = function (elementId, labels, data) {
    const ctx = document.getElementById(elementId);

    if (!ctx) return;

    // Destroy existing chart jika ada
    if (window[elementId + 'Instance']) {
        window[elementId + 'Instance'].destroy();
    }

    // Create new chart
    window[elementId + 'Instance'] = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Daily Reports',
                data: data,
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Daily Post Reports (Last 7 Days)'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}

// Inisialisasi DataTables setelah DOM ready
document.addEventListener('DOMContentLoaded', function () {
    initDataTable();
});

// Untuk Livewire v3 (jika pakai wire:navigate)
document.addEventListener('livewire:navigated', function () {
    initDataTable();
});

// Untuk Livewire v2
document.addEventListener('livewire:load', function () {
    Livewire.hook('message.processed', (message, component) => {
        initDataTable();
    });
});

function initDataTable() {
    // Destroy existing DataTable jika ada
    if ($.fn.DataTable.isDataTable('#reportedUsersTable')) {
        $('#reportedUsersTable').DataTable().destroy();
    }

    // Initialize DataTable
    if ($('#reportedUsersTable').length) {
        $('#reportedUsersTable').DataTable({
            responsive: true,
            pageLength: 10,
            order: [[0, 'desc']],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                },
                zeroRecords: "Tidak ada data yang ditemukan"
            }
        });
    }
}
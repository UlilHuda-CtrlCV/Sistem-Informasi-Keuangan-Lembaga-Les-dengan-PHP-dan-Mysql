    </div> <!-- Penutup .wrapper -->

    <!-- Footer -->
    <footer>
        <div class="text-center text-muted py-3">
            &copy; <?= date('Y') ?> <strong>Sistem Informasi Keuangan Lembaga Les</strong>
        </div>
    </footer>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        <?php if (isset($bulanLabels)): ?>
        const ctx = document.getElementById('grafikKeuangan').getContext('2d');
        const grafikKeuangan = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($bulanLabels) ?>,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: <?= json_encode($pemasukanData) ?>,
                        borderColor: 'rgba(54, 162, 235, 1)',
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Pengeluaran',
                        data: <?= json_encode($pengeluaranData) ?>,
                        borderColor: 'rgba(255, 99, 132, 1)',
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1000000,
                            callback: value => 'Rp ' + (value / 1000000) + ' jt'
                        }
                    }
                }
            }
        });
        <?php endif; ?>
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const toggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');

            if (toggle && sidebar) {
                toggle.addEventListener('click', function () {
                    sidebar.classList.toggle('collapsed');
                });
            } else {
                console.error("Elemen sidebarToggle atau sidebar tidak ditemukan");
            }
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }

        /* Gradient Background */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Floating particles animation */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(120, 219, 255, 0.3) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
            pointer-events: none;
            z-index: -1;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(2deg); }
            66% { transform: translateY(10px) rotate(-1deg); }
        }

        /* Enhanced card styles */
        .dashboard-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            box-shadow: 
                0 8px 32px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .dashboard-card:hover::before {
            transform: scaleX(1);
        }

        .dashboard-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 
                0 20px 60px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.1);
        }

        /* Header animation */
        .dashboard-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: slideDown 0.8s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Card stagger animation */
        .dashboard-card:nth-child(1) { animation: slideUp 0.6s ease-out 0.1s both; }
        .dashboard-card:nth-child(2) { animation: slideUp 0.6s ease-out 0.2s both; }
        .dashboard-card:nth-child(3) { animation: slideUp 0.6s ease-out 0.3s both; }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Chart container enhancements */
        .chart-container {
            position: relative;
            padding: 20px;
            border-radius: 15px;
            background: linear-gradient(145deg, #f8fafc, #e2e8f0);
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .chart-container:hover {
            background: linear-gradient(145deg, #ffffff, #f1f5f9);
            transform: scale(1.01);
        }

        /* Title styles */
        .chart-title {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 600;
            position: relative;
        }

        .chart-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
            animation: expandWidth 1s ease-out 0.5s both;
        }

        @keyframes expandWidth {
            from { width: 0; }
            to { width: 50px; }
        }

        /* Loading animation for charts */
        .chart-loading {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px;
        }

        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f4f6;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive enhancements */
        @media (max-width: 768px) {
            .dashboard-card {
                margin-bottom: 20px;
            }
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="dashboard-header p-6 mb-8 rounded-2xl mx-6 mt-6">
        <h1 class="text-3xl font-bold text-white text-center">Analytics Dashboard</h1>
        <p class="text-center text-white/80 mt-2">Real-time insights and performance metrics</p>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-6 pb-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Grafik: Tugas Selesai per Hari -->
            <div class="dashboard-card p-8">
                <h3 class="chart-title text-xl mb-6">Tugas Selesai (7 Hari Terakhir)</h3>
                <div class="chart-container">
                    <canvas id="tasksCompletedChart"></canvas>
                </div>
            </div>

            <!-- Grafik: Distribusi Status Tugas -->
            <div class="dashboard-card p-8">
                <h3 class="chart-title text-xl mb-6">Distribusi Status Tugas</h3>
                <div class="chart-container">
                    <div class="max-w-xs mx-auto">
                        <canvas id="taskStatusChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Grafik: Kinerja Pengguna -->
            <div class="dashboard-card lg:col-span-2 p-8">
                <h3 class="chart-title text-xl mb-6">Top 5 Pengguna (Berdasarkan Tugas Selesai)</h3>
                <div class="chart-container">
                    <canvas id="userPerformanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sample data untuk demo
        const completionLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        const completionData = [12, 19, 15, 8, 22, 18, 14];
        const statusLabels = ['Pending', 'In Progress', 'Completed'];
        const statusData = [25, 35, 40];
        const userLabels = ['John Doe', 'Jane Smith', 'Mike Johnson', 'Sarah Wilson', 'Alex Brown'];
        const userData = [28, 24, 22, 19, 16];

        // Menjalankan skrip setelah halaman dimuat
        document.addEventListener('DOMContentLoaded', function () {
            // Enhanced Chart.js configuration
            Chart.defaults.font.family = "'Inter', sans-serif";
            Chart.defaults.font.size = 12;
            Chart.defaults.color = '#64748b';

            // Grafik 1: Tugas Selesai per Hari (Line Chart)
            const ctx1 = document.getElementById('tasksCompletedChart').getContext('2d');
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: completionLabels,
                    datasets: [{
                        label: 'Tugas Selesai',
                        data: completionData,
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#667eea',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 3,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)',
                                drawBorder: false
                            },
                            ticks: {
                                padding: 10
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                padding: 10
                            }
                        }
                    },
                    elements: {
                        point: {
                            hoverBackgroundColor: '#764ba2'
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });

            // Grafik 2: Distribusi Status Tugas (Doughnut Chart)
            const ctx2 = document.getElementById('taskStatusChart').getContext('2d');
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusData,
                        backgroundColor: [
                            '#fbbf24',
                            '#3b82f6', 
                            '#10b981'
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 4,
                        hoverBorderWidth: 6,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        }
                    },
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });

            // Grafik 3: Kinerja Pengguna (Bar Chart)
            const ctx3 = document.getElementById('userPerformanceChart').getContext('2d');
            new Chart(ctx3, {
                type: 'bar',
                data: {
                    labels: userLabels,
                    datasets: [{
                        label: 'Jumlah Tugas Selesai',
                        data: userData,
                        backgroundColor: [
                            '#d65c15ff',
                            '#764ba2',
                            '#763ddfff',
                            '#d34c5eff',
                            '#4facfe'
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)',
                                drawBorder: false
                            },
                            ticks: {
                                padding: 10
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                padding: 10
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });

            // Set consistent height for charts
            document.getElementById('tasksCompletedChart').style.height = '300px';
            document.getElementById('taskStatusChart').style.height = '300px';
            document.getElementById('userPerformanceChart').style.height = '400px';
        });
    </script>
</body>
</html>
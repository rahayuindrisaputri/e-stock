const ctx = document.getElementById('grafik');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [
            'Barang Masuk',
            'Barang Keluar',
            'Stok Barang'
        ],
        datasets: [{
            label: 'Data Stok',
            data: [12, 8, 20],
            borderWidth: 1
        }]
    },
    options: {
        responsive:true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
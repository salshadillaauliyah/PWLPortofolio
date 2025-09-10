<div class="container mt-5">
  <div class="p-4 rounded shadow" style="background-color: rgba(255, 240, 245, 0.7); border: 2px solid #ffc8dd;">
    <h5 style="color: #d63384; font-family: 'Comic Sans MS', cursive, sans-serif;">💖 Selamat datang di Halaman Admin Marketplace 💖</h5>
    <p class="lead" style="color: #8e44ad; font-family: 'Comic Sans MS', cursive, sans-serif;">
      Melalui panel ini, Anda dapat mengelola kategori produk, artikel, slider, data transaksi, serta informasi member yang terdaftar dalam marketplace.
    </p>
  </div>

  <div id="grafik-member-distrik" class="mt-4"></div>
</div>

<!-- Highcharts scripts -->
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<script>
Highcharts.chart('grafik-member-distrik', {
    chart: {
        type: 'pie',
        backgroundColor: 'rgba(255, 240, 245, 0.3)',
        borderRadius: 15,
        style: {
            fontFamily: "'Comic Sans MS', cursive"
        }
    },
    title: {
        text: '📊 Jumlah Member Berdasarkan Distrik',
        style: {
            color: '#c71585',
            fontSize: '20px'
        }
    },
    tooltip: {
        valueSuffix: ' orang'
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            colors: ['#ffb6c1', '#dda0dd', '#ffc0cb', '#e6ccff', '#ff99cc', '#d8bfd8'],
            dataLabels: [{
                enabled: true,
                distance: 20,
                style: {
                    color: '#6a0572',
                    fontWeight: 'bold'
                }
            }, {
                enabled: true,
                distance: -40,
                format: '{point.percentage:.1f}%',
                style: {
                    fontSize: '1.2em',
                    textOutline: 'none',
                    opacity: 0.8,
                    color: '#fff'
                },
                filter: {
                    operator: '>',
                    property: 'percentage',
                    value: 10
                }
            }]
        }
    },
    series: [{
        name: 'Jumlah',
        colorByPoint: true,
        data: [
            <?php foreach ($jumlah_member_distrik as $key => $value): ?> 
            {
                name: '<?php echo $value['nama_distrik_member'] ?>',
                y: <?php echo $value['jumlah'] ?>
            },
            <?php endforeach ?>
        ]
    }]
});
</script>
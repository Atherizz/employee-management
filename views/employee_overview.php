<?php include 'header.php'; ?>

<div class="container">
    <h2>Ringkasan Karyawan</h2>
    
    <div style="background: #f5f5f5; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <div style="margin-bottom: 15px;">
            <strong>Total Karyawan:</strong> 
            <span style="font-size: 24px; color: #2c3e50;"><?php echo number_format($overview['total_employees'], 0, ',', '.'); ?></span>
        </div>
        
        <div style="margin-bottom: 15px;">
            <strong>Total Gaji per Bulan:</strong> 
            <span style="font-size: 24px; color: #27ae60;">Rp <?php echo number_format($overview['total_salary'], 0, ',', '.'); ?></span>
        </div>
        
        <div>
            <strong>Rata-rata Masa Kerja:</strong> 
            <span style="font-size: 24px; color: #3498db;"><?php echo number_format($overview['avg_tenure'], 1, ',', '.'); ?> tahun</span>
        </div>
    </div>

    <div style="margin-top: 20px;">
        <a href="index.php?action=dashboard" class="btn">Kembali ke Dashboard</a>
    </div>
</div>

<?php include 'footer.php'; ?>

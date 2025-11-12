<?php include 'views/header.php'; ?>

<h2>Statistik Gaji per Departemen</h2>
<p style="margin-bottom: 2rem; color: #666;">
    Data statistik gaji menggunakan fungsi agregat AVG(), MAX(), MIN() dan GROUP BY.
</p>

<table class="data-table">
    <thead>
        <tr>
            <th>Departemen</th>
            <th>Rata-rata Gaji</th>
            <th>Gaji Tertinggi</th>
            <th>Gaji Terendah</th>
            <th>Jumlah Karyawan</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $stats->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($row['department']); ?></strong></td>
                <td><strong>Rp <?php echo number_format($row['avg_salary'], 0, ',', '.'); ?></strong></td>
                <td>Rp <?php echo number_format($row['max_salary'], 0, ',', '.'); ?></td>
                <td>Rp <?php echo number_format($row['min_salary'], 0, ',', '.'); ?></td>
                <td style="text-align: center;">
                    <span style="padding: 0.25rem 0.75rem; background: #667eea; color: white; border-radius: 20px;">
                        <?php echo $row['employee_count']; ?>
                    </span>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'views/footer.php'; ?>

<?php include 'views/header.php'; ?>

<h2>Statistik Masa Kerja Karyawan</h2>
<p style="margin-bottom: 2rem; color: #666;">
    Data statistik masa kerja menggunakan COUNT(), CASE WHEN dan GROUP BY.
</p>

<table class="data-table">
    <thead>
        <tr>
            <th>Departemen</th>
            <th>Junior (&lt;1 tahun)</th>
            <th>Middle (1-3 tahun)</th>
            <th>Senior (&gt;3 tahun)</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $stats->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($row['department']); ?></strong></td>
                <td style="text-align: center;">
                    <span style="padding: 0.25rem 0.75rem; background: #3498db; color: white; border-radius: 20px;">
                        <?php echo $row['junior']; ?>
                    </span>
                </td>
                <td style="text-align: center;">
                    <span style="padding: 0.25rem 0.75rem; background: #f39c12; color: white; border-radius: 20px;">
                        <?php echo $row['middle']; ?>
                    </span>
                </td>
                <td style="text-align: center;">
                    <span style="padding: 0.25rem 0.75rem; background: #27ae60; color: white; border-radius: 20px;">
                        <?php echo $row['senior']; ?>
                    </span>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'views/footer.php'; ?>

<div class="mentor-section mt-3 pt-2 border-top">
    <p class="text-muted mb-2" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
        <i class="fa-solid fa-chalkboard-user me-1"></i> Mentor Pengampu:
    </p>
    
    <div class="d-flex flex-wrap gap-1">
        <?php if (isset($result) && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <span class="badge bg-light text-dark border border-secondary-subtle" 
                      style="font-size: 0.75rem; font-weight: 500; padding: 5px 8px;">
                    <?= htmlspecialchars($row['nama']); ?>
                </span>
            <?php endwhile; ?>
        <?php else: ?>
            <span class="text-muted fst-italic" style="font-size: 0.75rem;">Belum ada mentor</span>
        <?php endif; ?>
    </div>
</div>
<div class="row">
	<div class="col-md-3">
		<h5 style="font-weight: bold;">TOTAL ACTIVE</h5>
		<span style="color: #000;"><?php echo number_format($total_active_amount, 2, '.', ','); ?></span>
	</div>
	<div class="col-md-3">
		<h5 style="font-weight: bold;">TOTAL APPROVED</h5>
		<span style="color: #000;"><?php echo number_format($total_completed_amount, 2, '.', ','); ?></span>
	</div>
	<div class="col-md-3">
		<h5 style="font-weight: bold;">TOTAL PARTIAL</h5>
		<span style="color: #000;"><?php echo number_format($total_partial_amount, 2, '.', ','); ?></span>
	</div>
	<div class="col-md-3">
		<h5 style="font-weight: bold;">TOTAL FULL</h5>
		<span style="color: #000;"><?php echo number_format($total_full_amount, 2, '.', ','); ?></span>
	</div>
</div>
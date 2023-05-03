<div class="row">
	<div class="col-md-6">
		<table id="cash_table" class="table table-striped table-bordered datatable table-responsive">
			<thead>
				<tr>
					<th class="text-center">Category</th>
					<th class="text-center">Total Sales</t>
				</tr>
			</thead>
			<tbody>
				<?php
					if(!empty($category)){
						foreach($category as $row){
				?>
				<tr>
					<td><?php echo $row['category_name'];?></td>
					<td class="text-right"><?php echo number_format(round($row['total_sales'],2),2);?></td>
				</tr>
				<?php
						}
					}
				?>
			</tbody>
		</table>
	</div>

	<div class="col-md-6">
		<table id="cred_table" class="table table-striped table-bordered datatable table-responsive">
			<thead>
				<tr>
					<th class="text-center">Salesman</th>
					<th class="text-center">Total Sales</t>
				</tr>
			</thead>
			<tbody>
				<?php
					if(!empty($salesman)){
						foreach($salesman as $row){
				?>
				<tr>
					<td><?php echo $row['name'];?></td>
					<td class="text-right"><?php echo number_format(round($row['total_sales'],2),2);?></td>
				</tr>
				<?php
						}
					}
				?>
			</tbody>
		</table>
	</div>
</div>
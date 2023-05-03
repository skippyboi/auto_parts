<table id="item_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">Item ID</th>
            <th style="text-align:center;">Item Code</th>
            <th style="text-align:center;">Item Description</th>
            <th style="text-align:center;">Price</th>
            <?php if($this->session->userdata('user_type') == '1'){ ?>
            <th style="text-align:center;">Cost of Goods</th>
            <th style="text-align:center;">Supplier</th>
            <?php } ?>
        </tr>
    </thead>
    <tbody class="item_contents">
        <?php 
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['item_id'];?></td>
            <td class="text-center"><?php echo $row['item_code'];?></td>
            <td><?php echo $row['item_description'];?></td>
            <td class="text-right"><?php echo number_format(round($row['price'],2),2);?></td>
            <?php if($this->session->userdata('user_type') == '1'){ ?>
            <td class="text-right"><?php echo number_format(round($row['cost_goods'],2),2);?></td>
            <td><?php echo $row['supplier'];?></td>
            <?php } ?>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>
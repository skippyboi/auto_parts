<table id="returnlist_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th style="text-align:center;">TRANS DATE</th>
            <th style="text-align:center;">TRANS NO</th>
            <th style="text-align:center;">ITEM DESCRIPTION</th>
            <th style="text-align:center;">QTY</th>
            <th style="text-align:center;">BIN LOCATION</th>
            <th style="text-align:center;">RETURN BY</th>
        </tr>
    </thead> 
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
            <td style="text-align:center;"><?php echo $row['trans_no'];?></td>
            <td><?php echo $row['item_description'];?></td>
            <td style="text-align:center;"><?php echo $row['in_qty'];?></td>
            <td style="text-align:center;"><?php echo $row['bin_location']; ?></td>
            <td style="text-align:center;"><?php echo $row['trans_by']; ?></td>
        </tr>
        <?php
                    
                }
            }
        ?>
    </tbody>                           
</table>
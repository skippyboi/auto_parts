<table id="sales_list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th style="text-align:center;<?php if($type == 'QUOTATION'){ ?>display:none;<?php } ?>">STATUS</th>
            <th style="text-align:center;">TRANS DATE</th>
            <th style="text-align:center;">TRANS NO</th>
            <th style="text-align:center;">REF NO</th>
            <th style="text-align:center;">CUSTOMER</th>
            <th style="text-align:center;">AMOUNT</th>
            <th style="text-align:center;">TRANS BRANCH</th>
            <?php if($type == 'SALES'){ ?>
            <th style="text-align:center;">PARTICULARS</th>
            <th style="text-align:center;">MODE STATUS</th>
            <?php } ?>
            <th style="text-align:center;">ACTION</th>
        </tr>
    </thead> 
    <tbody>
        <?php
            $total = 0.00;
            if($list_main > 0){
                foreach($list_main as $row){
                    
                    $total += $row['total_amount'];
        ?>
        <tr>
            <td style="text-align:center;<?php if($type == 'QUOTATION'){ ?>display:none;<?php } ?>">
                <?php
                    if($type == 'SALES'){
                        if($row['status'] == 'CANCELLED'){
                ?>
                <span class="btn btn-success btn-xs">CANCELLED</span>
                <?php
                        }elseif($row['balance'] == '0'){
                
                ?>
                <span class="btn btn-primary btn-xs">FULLY PAID</span>
                <?php
                        }elseif($row['balance'] > '0' && $row['balance'] < $row['total_amount']){
                ?>
                <span class="btn btn-warning btn-xs">PARTIAL</span>
                <?php
                        }else{
                            if(date('Y-m-d') > $row['due_date']){
                ?>
                <span class="btn btn-danger btn-xs">OVERDUE</span>
                <?php
                            }else{
                ?>
                <span class="btn btn-warning btn-xs">UNPAID</span>
                <?php
                            }
                        }
                    }else{
                        echo $row['status'];
                    }
                ?>
            </td>
            <!-- <td style="text-align:center;<?php if($type == 'QUOTATION'){ ?>display:none;<?php } ?>">
                <?php
                    if($type == 'SALES'){
                        if($row['balance'] > '0'){
							
							$start_ts = strtotime($row['due_date']);
							$end_ts = strtotime(date('Y-m-d'));
							
                            if( $end_ts > $start_ts ){

								$start_ts = strtotime($row['due_date']);
                                $end_ts = strtotime(date('Y-m-d'));
                                $diff = $end_ts - $start_ts;
                                echo 'Due '.round($diff / 86400).' day/s ago';
                            }
                        }
                    }
                ?>
            </td> -->
            <td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['sales_order_date']));?></td>
            <td style="text-align:center;"><?php echo $row['sales_order_no'];?></td>
            <td style="text-align:center;"><?php echo $row['reference_no'];?></td>
            <!-- <td style="text-align:center;"><?php echo $row['customer_po_no'];?></td> -->
            <td><?php echo $row['customer_name'];?></td>
            <td style="text-align:right;"><?php echo number_format(round($row['total_amount'],2),2);?></td>
            <td style="text-align:center;"><?php echo $row['trans_branch'];?></td>
            <?php if($type == 'SALES'){ ?>
            <td><?php echo $row['remarks'];?></td>
            <td style="text-align:right;"><?php echo $row['mode_status']; ?></td>
            <?php } ?>
            <td style="text-align:center;">
                <?php
                    if($type == 'QUOTATION'){
                ?>
                <a href="<?php echo site_url('index.php/sales/convert_sales/').$row['id'];?>" style="cursor:pointer;"><span id="convert_sales" data-id="<?php echo $row['id'];?>" class="fa fa-retweet"></span></a>
                <?php
                    }
                ?>
                <span id="item_details" style="cursor:pointer;" data-id="<?php echo $row['id'];?>" class="fa fa-tags"></span>
                <?php
                    if($row['status'] == 'PENDING'){
                        if($type == 'SALES'){
                            if($this->session->userdata('user_type') == 'ADMIN'){
                ?>
                <span style="cursor:pointer;" class="fa fa-pencil modify" title="Modify This" data-id="<?php echo $row['id'];?>"></span>
                <?php       } ?>
                <span style="cursor:pointer;" class="fa fa-check approve" title="Approve This" data-id="<?php echo $row['id'];?>"></span>
                <?php
                        }
                    }elseif($row['status'] != 'CANCELLED'){
                        if($row['mode_status'] == '' && $type == 'SALES'){
                            if($this->session->userdata('user_type') == 'ADMIN'){
                ?>
                <span style="cursor:pointer;" class="fa fa-pencil-square modifym" title="Modify This" data-id="<?php echo $row['id'];?>"></span>
                <?php       } ?>
                <span style="cursor:pointer;" class="fa fa-shopping-cart pickup" title="Pick Up This" data-id="<?php echo $row['id'];?>"></span>
                <span style="cursor:pointer;" class="fa fa-truck deliver" title="Deliver This" data-id="<?php echo $row['id'];?>"></span>
                <?php
                        }
                    }
                ?>
                <span style="cursor:pointer;" class="fa fa-trash cancel" title="Cancel This" data-id="<?php echo $row['id'];?>"></span>
                <span style="cursor:pointer;" class="fa fa-print print" title="Print With Discount" data-id="<?php echo $row['id'];?>"></span>
                <span style="cursor:pointer;" class="fa fa-print printd" title="Print W/O Discount" data-id="<?php echo $row['id'];?>"></span>
            </td>
        </tr>
        <?php
                    
                }
            }
        ?>
    </tbody>                           
</table>
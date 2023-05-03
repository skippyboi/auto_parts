 <table class="table table-content table-striped table-responsive purchase-history">
                        <thead>
                            <tr>
                                <th style="text-align:center;">SUPPLIER</th>
                                <th style="text-align:center;">PO NUMBER</th>
                                <th style="text-align:center;">REFERENCE NO</th>
                                <th style="text-align:center;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($purchases > 0){
                                foreach($purchases AS $rows){?>
                            <tr>
                                <td style="text-align:center;"><?php echo $rows['supplier']; ?></td>
                                <td style="text-align:center;"><?php echo $rows['po_no'];?></td>
                            </tr>
                                <?php }
                            }?>
                        </tbody>
                    </table>
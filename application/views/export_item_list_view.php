<?xml version="1.0"?>
<?mso-application progid="Excel.Sheet"?>
<Workbook
  xmlns:x="urn:schemas-microsoft-com:office:excel"
  xmlns="urn:schemas-microsoft-com:office:spreadsheet"
  xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">

    <Styles>
        <Style ss:ID="Default" ss:Name="Normal">
            <Alignment ss:Vertical="Bottom"/>
            <Borders/>
            <Font/>
            <Interior/>
            <NumberFormat/>
            <Protection/>
        </Style>
        <Style ss:ID="s27">
            <Font x:Family="Swiss" ss:Color="#0000FF" ss:Bold="1"/>
        </Style>
        <Style ss:ID="s21">
            <NumberFormat ss:Format="yyyy\-mm\-dd"/>
        </Style>
        <Style ss:ID="s22">
            <NumberFormat ss:Format="yyyy\-mm\-dd\ hh:mm:ss"/>
        </Style>
        <Style ss:ID="s23">
            <NumberFormat ss:Format="hh:mm:ss"/>
        </Style>
    </Styles>

    <Worksheet ss:Name="Sheet1">
        <ss:Table>
            <ss:Row>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">ID</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">CATEGORY</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">ITEM CODE</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">ITEM NAME</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">ITEM DESCRIPTION</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">UNIT MEASURE</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">REORDER POINT</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">MODEL</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">YEAR</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">BRAND</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">OEM NO</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">POSITION</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">SIZE</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">PRICE</Data></ss:Cell>
                <?php if($this->session->userdata('user_type') == '1'){ ?>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">COST OF GOODS</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">SUPPLIER</Data></ss:Cell>
                <?php } ?>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">STATUS</Data></ss:Cell>
            </ss:Row>
            <?php
                if(!empty($list)){
                    foreach($list as $row){
            ?>
            <ss:Row>
                <ss:Cell><Data ss:Type="Number"><?php echo $row['id'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['category'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['item_code'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['item_name'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['item_description'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['unit_measure'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="Number"><?php echo $row['reorder_level'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['model'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['year'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['brand'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['oem_no'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['position'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['size'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="Number"><?php echo $row['unit_price'];?></Data></ss:Cell>
                <?php if($this->session->userdata('user_type') == '1'){ ?>
                <ss:Cell><Data ss:Type="Number"><?php echo $row['cost_goods'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['supplier'];?></Data></ss:Cell>
                <?php } ?>
                <ss:Cell><Data ss:Type="String"><?php echo $row['status'];?></Data></ss:Cell>
            </ss:Row>
            <?php
                    }
                }
            ?>
        </ss:Table>
    </Worksheet>
</Workbook>
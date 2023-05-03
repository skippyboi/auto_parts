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
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">ITEM CODE</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">ITEM DESCRIPTION</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">PRICE</Data></ss:Cell>
                <?php if($this->session->userdata('user_type') == '1'){ ?>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">COST OF GOODS</Data></ss:Cell>
                <ss:Cell  ss:StyleID="s27"><Data ss:Type="String">SUPPLIER</Data></ss:Cell>
                <?php } ?>
            </ss:Row>
            <?php
                if(!empty($list)){
                    foreach($list as $row){
            ?>
            <ss:Row>
                <ss:Cell><Data ss:Type="Number"><?php echo $row['id'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['item_code'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['item_description'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="Number"><?php echo $row['unit_price'];?></Data></ss:Cell>
                <?php if($this->session->userdata('user_type') == '1'){ ?>
                <ss:Cell><Data ss:Type="Number"><?php echo $row['cost_goods'];?></Data></ss:Cell>
                <ss:Cell><Data ss:Type="String"><?php echo $row['supplier'];?></Data></ss:Cell>
                <?php } ?>
            </ss:Row>
            <?php
                    }
                }
            ?>
        </ss:Table>
    </Worksheet>
</Workbook>
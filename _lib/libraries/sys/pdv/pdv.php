<?php

class MYPDF extends TCPDF {
	var $grid = false;
	
	function DrawGrid()
	{
		if($this->grid===true){
			$spacing = 5;
		} else {
		   $spacing = $this->grid;
		}
		$this->SetDrawColor(204,255,255);
		$this->SetLineWidth(0.35);
		for($i=0;$i<$this->w;$i+=$spacing){
		    $this->Line($i,0,$i,$this->h);
		}
		for($i=0;$i<$this->h;$i+=$spacing){
		    $this->Line(0,$i,$this->w,$i);
		}
		$this->SetDrawColor(0,0,0);

		$x = $this->GetX();
		$y = $this->GetY();
		$this->SetTextColor(204,204,204);
		for($i=20;$i<$this->h;$i+=19){
			$this->SetXY(1,$i-3);
			$this->Write(4,$i);
		}
		for($i=20;$i<(($this->w)-($this->rMargin)-10);$i+=20){
			$this->SetXY($i-1,1);
			$this->Write(4,$i);
		}
		$this->SetXY($x,$y);
	}
	
	public function Header() {
        if($this->grid)
            $this->DrawGrid();

			$this->SetY(15);
		
			$img_header='<img src="../_lib/img/logo_funap_gov_teste.png">';
			$this->writeHTMLCell(193,'','', 5,$img_header, '', 0, 0, true, 'C', true);
    }
	
	public function Footer() {
		
		if($this->grid)
		    $this->DrawGrid();

               /*/*$this->SetY(0); 
				$this->SetX(0); */
		$this->SetY(1); 
			
		//$this->Image("http://10.14.30.42/scriptcase9/app/intranet/_lib/img/assinatura.jpg", 0, 0,345, 115, '', '', 'T', false, 900, '', false, false, 1, false, false, false);
		//$this->writeHTML($html, true, false, true, false, '');
        
    }

}
?>
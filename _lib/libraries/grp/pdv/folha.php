<?php

class MYPDF extends TCPDF {
	var $grid = false;
	//sc_pdf_add_font(“Verdana”, “N”,“c:/fonts/verdana.ttf”);
	//addTTFfont(Verdana”, “N”,“c:/fonts/verdana.ttf”);
	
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
        // get the current page break margin
        $bMargin = $this->getBreakMargin();
        // get current auto-page-break mode
        $auto_page_break = $this->AutoPageBreak;
        // disable auto-page-break
        $this->SetAutoPageBreak(false, 0);
        // set bacground image
        //$img_file = K_PATH_IMAGES.'http://10.14.30.42/scriptcase9/app/intranet/_lib/img/assinatura.jpg';
		//$img_file = '../_lib/img/assinatura.jpg';
        //$this->Image($img_file, 0, 0, 448, 143, '', '', '', false, 300, '', false, false, 0);
        // restore auto-page-break status
        $this->SetAutoPageBreak($auto_page_break, $bMargin);
        // set the starting point for the page content
        $this->setPageMark();
    }
	/*function Header()
	{
		if($this->grid)
		    $this->DrawGrid();
		
			
	}*/
	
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
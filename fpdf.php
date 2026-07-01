<?php
class FauxPDF {
  private $html = '';
  function AddPage(){}
  function SetFont($f,$s='',$z=12){}
  function Cell($w,$h,$txt){ $this->html .= htmlspecialchars($txt).' '; }
  function Ln($h=6){ $this->html .= "<br>"; }
  function Output($dest='I',$name='invoice.pdf'){
    header('Content-Type: text/html; charset=utf-8');
    echo "<h3>$name</h3>".$this->html;
  }
}
if(!class_exists('FPDF')){ class FPDF extends FauxPDF {} }

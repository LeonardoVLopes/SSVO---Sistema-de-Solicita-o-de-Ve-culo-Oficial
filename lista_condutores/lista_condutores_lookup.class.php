<?php
class lista_condutores_lookup
{
//  
   function lookup_cond_status(&$cond_status) 
   {
      $conteudo = "" ; 
      if ($cond_status == "1")
      { 
          $conteudo = "Ativo";
      } 
      if ($cond_status == "0")
      { 
          $conteudo = "Inativo";
      } 
      if (!empty($conteudo)) 
      { 
          $cond_status = $conteudo; 
      } 
   }  
}
?>

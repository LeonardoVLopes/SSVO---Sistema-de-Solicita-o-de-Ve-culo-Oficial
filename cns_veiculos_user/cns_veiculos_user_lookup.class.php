<?php
class cns_veiculos_user_lookup
{
//  
   function lookup_status(&$status) 
   {
      $conteudo = "" ; 
      if ($status == "1")
      { 
          $conteudo = "Ativo";
      } 
      if ($status == "0")
      { 
          $conteudo = "Inativo";
      } 
      if (!empty($conteudo)) 
      { 
          $status = $conteudo; 
      } 
   }  
}
?>

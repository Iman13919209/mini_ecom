(function(){
  function pingSales(){
    fetch('sales_ping.php').then(r=>r.json()).then(d=>{
      if(d && d.popup){ alert(d.message); }
    }).catch(()=>{});
  }
  setInterval(pingSales, 1*60*1000);
})();

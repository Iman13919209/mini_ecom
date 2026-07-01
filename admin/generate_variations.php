<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$selected = $_POST['attr'] ?? [];
$sets = [];
foreach($selected as $aid=>$vals){
  $vals = array_map('intval', $vals);
  if(count($vals)>0) $sets[(int)$aid] = $vals;
}
if(empty($sets)){
  echo '<div class="alert alert-warning">Select at least one attribute value.</div>'; exit;
}
$names=[]; foreach(array_keys($sets) as $aid){
  $a = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM attributes WHERE id=$aid"));
  $names[$aid] = $a['name'];
}
$valNames=[];
$all = implode(',', array_unique(array_merge(...array_values($sets))));
if($all){
  $res = mysqli_query($conn,"SELECT id,value,attribute_id FROM attribute_values WHERE id IN ($all)");
  while($r=mysqli_fetch_assoc($res)){ $valNames[$r['id']] = ['value'=>$r['value'],'aid'=>$r['attribute_id']]; }
}
$attrIds = array_keys($sets);
$combinations = [[]];
foreach($attrIds as $aid){
  $new=[];
  foreach($combinations as $comb){
    foreach($sets[$aid] as $vid){
      $tmp=$comb; $tmp[$aid]=$vid; $new[]=$tmp;
    }
  }
  $combinations=$new;
}
echo '<table class="table table-bordered"><thead><tr><th>Variation</th><th>SKU</th><th>Price</th><th>Stock</th><th>Status</th></tr></thead><tbody>';
foreach($combinations as $i=>$comb){
  $labelParts=[]; foreach($comb as $aid=>$vid){ $labelParts[] = $names[$aid].': '.$valNames[$vid]['value']; }
  $label = implode(' | ', $labelParts);
  echo '<tr>';
  echo '<td>'.htmlspecialchars($label).'<input type="hidden" name="variations['.$i.'][combo]" value="'.htmlspecialchars(json_encode($comb)).'"></td>';
  echo '<td><input class="form-control form-control-sm" name="variations['.$i.'][sku]" required></td>';
  echo '<td><input type="number" min="0" step="0.01" class="form-control form-control-sm" name="variations['.$i.'][price]" required></td>';
  echo '<td><input type="number" min="0" class="form-control form-control-sm" name="variations['.$i.'][stock]" required></td>';
  echo '<td><select name="variations['.$i.'][status]" class="form-select form-select-sm"><option>Active</option><option>Hidden</option></select></td>';
  echo '</tr>';
}
echo '</tbody></table>';

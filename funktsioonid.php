<?php
require ("config.php");
 global $connect;

 //funktsioon tellimuse lisamiseks
  function lisaTellimus($algus, $ots, $aeg)
  {
      global $connect;
      $stmt = $connect->prepare("INSERT INTO autoveod (algus, ots, aeg) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $algus, $ots, $aeg);
      $stmt->execute();
      $stmt->close();
  }

//juhi määramise funktsioon
function lisajuht($id, $juht)
{
    global $connect;
    $stmt = $connect->prepare("UPDATE autoveod SET juht=? WHERE id=?");
    $stmt->bind_param("si", $juht, $id);
    $stmt->execute();
    $stmt->close();
}

//transpordi määramise funktsioon
function lisasoiduk($id, $autonr){
      global $connect;
        $stmt = $connect->prepare("UPDATE autoveod SET autonr=? WHERE id=?");
        $stmt->bind_param("si", $autonr, $id);
        $stmt->execute();
        $stmt->close();
}

//funktsioon täidetud tellimuse märkimiseks
function valmis($id)
{
    global $connect;
    $kask=$connect->prepare(
        "UPDATE autoveod SET valmis=1 WHERE id=?");
    $kask->bind_param("i", $id);
    $kask->execute();
    $kask->close();
}

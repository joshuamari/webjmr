<?php
#region DB Connect
require_once "../Includes/dbconnectwebjmr.php";
#endregion
#region Initialize Variables
$id='';
if(isset($_REQUEST['id'])){
    $id=$_REQUEST['id'];
}
$projName='';
if(isset($_REQUEST['editPName'])){
    $projName=$_REQUEST['editPName'];
}
$orderNum=NULL;
if(!empty($_REQUEST['editPOrder'])){
    $orderNum=$_REQUEST['editPOrder'];
}
$buic=NULL;
if(!empty($_REQUEST['editPBUIC'])){
    $buic=$_REQUEST['editPBUIC'];
}
$khiIndirect=NULL;
if(isset($_REQUEST['khiIndirect']) && ($_REQUEST['khiIndirect']==='0' || $_REQUEST['khiIndirect']==='1')){
    $khiIndirect=(int)$_REQUEST['khiIndirect'];
}
if($khiIndirect===NULL){
    echo "Select a category";
    exit;
}
#endregion
#region Update Query
$directStmt=$connwebjmr->prepare("SELECT fldDirect FROM projectstable WHERE fldID=:id AND fldDelete='0'");
$directStmt->execute([":id"=>$id]);
$fldDirect=$directStmt->fetchColumn();
if($fldDirect===false){
    echo "Project not found";
    exit;
}
if((int)$fldDirect===0){
    echo "Default projects stay KDT Indirect";
    exit;
}
$updateQ="UPDATE projectstable SET fldProject=:projName,fldOrder=:orderNum,fldBUIC=:buic,fldKHIIndirect=:khiIndirect WHERE fldID=:id";
$updateStmt=$connwebjmr->prepare($updateQ);
$updated=$updateStmt->execute([":projName"=>$projName,":orderNum"=>$orderNum,":buic"=>$buic,":khiIndirect"=>$khiIndirect,":id"=>$id]);
if(!$updated){
    echo "Could not update project";
}
#endregion
?>
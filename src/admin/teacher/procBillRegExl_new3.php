<?php
$serverNameArr = explode("/",str_replace($_SERVER['DOCUMENT_ROOT'], "", __DIR__));
$serverName = $serverNameArr[1];

include_once $_SERVER['DOCUMENT_ROOT']."/$serverName/lib/define.html" ;

//== header 
//include_once ROOT_DIR."/inc/header-mainCss.html" ;

include_once ROOT_DIR."/lib/js.html" ;

ini_set("display_errors", 1);
error_reporting(E_ALL ^E_WARNING ^ E_NOTICE ^ E_DEPRECATED  ^ E_USER_DEPRECATED);

header("Content-Type:text/html;charset=utf-8") ;
mysqli_query($cCon,"set names utf8;");

ini_set('memory_limit','512M');


$name = $_FILES["xlsFile"]["name"] ;
$filename = addTime2FileStr($name); //== timestamp추가

$uploadDir = "./xlsUpload/" ;
$uplaodFile = $uploadDir.$filename;

move_uploaded_file($_FILES['xlsFile']['tmp_name'], $uplaodFile);


//testing_dsp("post");
//testing_dsp($filename);
//testing_dsp($uplaodFile);


require_once ROOT_DIR.'/PHPExcel/Classes/PHPExcel.php';

$objPHPExcel = new PHPExcel();
$allData = array();
//$uplaodFile = iconv("UTF-8", "EUC-KR", $uplaodFile);

testing_dsp($filename);

//exit;


try {

    // 업로드한 PHP 파일을 읽어온다.
    $objPHPExcel = PHPExcel_IOFactory::load($uplaodFile);
    $extension = strtoupper(pathinfo($uplaodFile, PATHINFO_EXTENSION));
	$sheetsCount = $objPHPExcel -> getSheetCount();
	
    // 첫번째 시트만 읽기
	$sheetsCount = 1 ;
    for($sheet = 0; $sheet < $sheetsCount; $sheet++) {

          $objPHPExcel -> setActiveSheetIndex($sheet);
          $activesheet = $objPHPExcel -> getActiveSheet();
          $cntRow = $activesheet -> getHighestRow();             
          $cntCol = $activesheet -> getHighestColumn();

          //if($cntCol == "WMP") $cntCol = 200 ;


          //$lastColStr = $activesheet->getHighestDataColumn();
          $lastColNum = 100;
          $cntCol = PHPExcel_Cell::stringFromColumnIndex($lastColNum - 1);

          testing_dsp("Data : $cntRow * $cntCol ") ;



		  //exit;

          for($row = 3; $row <= $cntRow; $row++) {
            $rowData = $activesheet -> rangeToArray("A" . $row . ":" . $cntCol . $row, NULL, TRUE, FALSE);

			////testing_dsp($rowData[0]) ;

            $allData[] = $rowData[0];
          }

		  ////testing_dsp( $allData[2] ) ;
    }
} catch(exception $exception) {
    //echo $exception;
	
	echo "
			<script>
				parent.childPnoti('파일읽기 실패', '파일을 읽는 중 오류가 발생하였습니다.', 'error', 2000) ;
			</script>
		";

	exit;
}

//exit;

//== 기존데이터 삭제 선택시 
/*
if($isDelete == "delAll")
{
	//=== 임시 테이블 _del_dump 로 데이터 이전 
	$sql ="select * from $tbl " ;
	moveTblData($tbl, " db_state='Y' or db_state='D' ") ;

	//=== 삭제 

	$dsql = " delete from $tbl	";

	//testing_dsp("$dsql");
	mysqli_query($cCon2, $dsql) or errDsp(mysqli_error($cCon2));

	
	mysqli_close($cCon2);
}
*/


//$teacher_type = "강사" ;


$arrCnt = count($allData) ;

testing_dsp("total cnt : ".$arrCnt);

testing_dsp($allData[0]) ;
testing_dsp($allData[1]) ;
//exit;

//======>>>> 통계 리스트 페이지 데이터 입력 

testing_dsp("post") ;

$insertArr['title'] = $title ;
$insertArr['month'] = $month ;

$insertArr['bill_type'] = $bill_type ;



$insertArr['file_name'] = $filename ;
$insertArr['total_cnt'] = $arrCnt ;
$insertArr['register_id'] = $_SESSION['sess_AID']  ;


$iSql = makeInsertSqlbyArr($billTbl, $insertArr);
$res = mysqli_query($cCon, $iSql) or errDsp(mysqli_error($cCon)); 
$insert_seq = mysqli_insert_id($cCon) ;

testing_dsp("[$insert_seq] $iSql");


//======<<<< 통계 리스트 페이지 데이터 입력 



//exit;

unset($error_message) ;
unset($success_message) ;

foreach($allData as $arr) {

	testing_dsp($arr, "blue") ;
	//exit;

	//continue;
	
	unset($inArr) ;  //== 초기화

	
	//== 컬럼 빈공간 처리 
	if(count($arr) >= 46)
	{
		$forCnt = 46 ;
	}
	else 
	{
		$forCnt = count($arr) ;
	}

	
	for($a=0 ; $a < $forCnt ; $a++)
	{
		//${"c".$a} = clearStr($arr[$a]) ; //== 공백제거
		${"c".$a} = trim($arr[$a]) ; //== trim
	}


	$emp_code    =   $c0   ;
	$name    =   $c1   ;

	$dept = $c2	;
	$ssn    =   $c3   ;

	$cellphone_ori    =   $c4   ;
	$cellphone    =   getClearCP($cellphone_ori)   ;

	$join_date    =   $c5   ;
	$out_date    =   $c4   ;

	
	
	
	$position    =   $c7   ;

	testing_dsp($cellphone_ori, "red") ; 
	testing_dsp($position, "red") ; 

	$working_day  = $c8  ;
	$working_hour  = $c9  ;
	$jh_hour  = $c10  ;
	$yj_hour  = $c11  ;
	$yg_hour  = $c12  ;
	$hy_hour  = $c13  ;
	$sigup  = $c14  ;
	$s_ki  = $c15  ;
	$s_sang  = $c16  ;
	$s_sik  = $c17  ;
	$s_car  = $c18  ;

	$research = $c19 ;

	$s_yj  = $c20  ;
	$s_yg  = $c21  ;
	$s_hy  = $c22  ;
	$s_total  = $c23  ;


	$d_kuk  = $c24  ;
	$d_kun  = $c25  ;
	$d_ko  = $c26 ;
	$d_jang  = $c27  ;
	$d_so  = $c28  ;
	$d_jiso  = $c29  ;

	$jungdo  = $c30  ;
	$jungdoji  = $c31  ;


	//$d_sun  = $c29  ;
	$d_total  = $c32  ;
	$chain  = $c33  ;

    $e_time  = $c34  ;
    $r_time  = $c35  ;


	

	/*
	//== 신규
	$working_day    =   $c25   ;
	$working_hour    =   $c26   ;
	$jh_hour    =   $c27   ;
	$yj_hour    =   $c28   ;
	$yg_hour    =   $c29   ;
	$hy_hour    =   $c30   ;
	$sigup    =   $c31   ;
	$comment    =   $c32   ;

	$s_ki    =   $c8   ;
	$s_sang    =   $c9   ;
	$s_sik    =   $c10   ;
	$s_car    =   $c11   ;
	//$s_syk    =   $c12   ;
	$s_total    =   $c13   ;
	$d_kuk    =   $c14   ;
	$d_kun    =   $c15   ;
	$d_ko   =   $c16   ;
	$d_jang    =   $c17   ;
	$d_so    =   $c18   ;
	$d_jiso    =   $c19   ;
	$d_hak    =   $c20   ;
	$d_etc    =   $c21   ;
	$d_sun    =   $c22   ;
	$d_total    =   $c23   ;
	$chain    =   $c24   ;

	$s_yj    =   $c33   ;
	$s_yg    =   $c34   ;
	$s_hy    =   $c35   ;

	*/







	$bill_seq = $insert_seq ;

//bill_type
//month

	//exit;
	//continue;

    testing_dsp($filename);
	//== 빈 공란일 경우
	//if(empty($name) || empty($cellphone))
    if(empty($name))
	{
		continue ;
	}

	//== 이름이 없을 경우 데이터 미처리 
	//if(empty($op_name)) continue ;


	$inArr['bill_seq'] = $bill_seq  ;
	$inArr['bill_type'] = $bill_type  ;
	$inArr['month'] = $month  ;
	$inArr['emp_code'] = $emp_code  ;
	$inArr['name'] = $name  ;
	$inArr['ssn'] = $ssn  ;

    $inArr['e_time'] = $e_time  ;
    $inArr['r_time'] = $r_time  ;

	$sLen = strlen($join_date)  ;	
	$eLen = strlen($out_date)  ;	

	if($sLen == "5") //== 36526 으로 표현
	{
		testing_dsp($join_date, "blue") ; 
		$join_date = ( $join_date - 25569 ) * 86400 - 60 * 60 * 9;
		testing_dsp($join_date, "blue") ; 

		$join_date = round( $join_date * 10 ) / 10;
		testing_dsp($join_date, "blue") ; 
		$join_date = date('Y-m-d', $join_date);
		testing_dsp($join_date, "blue") ; 
	}
	else 
	{
		$join_date = $join_date ;
	}

	$inArr['join_date'] = $join_date  ;
	$inArr['out_date'] = $out_date  ;
	
	$inArr['cellphone'] = $cellphone  ;
	$inArr['cellphone_ori'] = $cellphone_ori  ;
	
	$inArr['position'] = $position  ;
	$inArr['dept'] = $dept  ;
	$inArr['s_ki'] = $s_ki  ;
	$inArr['s_sang'] = $s_sang  ;
	$inArr['s_sik'] = $s_sik  ;
	$inArr['s_car'] = $s_car  ;
	$inArr['s_syk'] = $s_syk  ;
	$inArr['s_total'] = $s_total  ;
	$inArr['d_kuk'] = $d_kuk  ;
	$inArr['d_kun'] = $d_kun  ;
	$inArr['d_ko'] = $d_ko  ;
	$inArr['d_jang'] = $d_jang  ;
	$inArr['d_so'] = $d_so  ;
	$inArr['d_jiso'] = $d_jiso  ;
	$inArr['d_hak'] = $d_hak  ;
	$inArr['d_etc'] = $d_etc  ;
	$inArr['d_sun'] = $d_sun  ;
	$inArr['d_total'] = $d_total  ;
	$inArr['chain'] = $chain  ;


	$inArr['research'] = $research  ;
	$inArr['jungdo'] = $jungdo  ;
	$inArr['jungdoji'] = $jungdoji  ;

	
	//== 신규
	$inArr['new_flag'] = "Y" ;

	$inArr['working_day'] = $working_day  ;
	$inArr['working_hour'] = $working_hour  ;
	$inArr['jh_hour'] = $jh_hour  ;
	$inArr['yj_hour'] = $yj_hour  ;
	$inArr['yg_hour'] = $yg_hour  ;
	$inArr['hy_hour'] = $hy_hour  ;
	$inArr['sigup'] = $sigup  ;
	$inArr['comment'] = $comment  ;

	$inArr['s_yj'] = $s_yj  ;
	$inArr['s_yg'] = $s_yg  ;
	$inArr['s_hy'] = $s_hy  ;



	//testing_dsp($inArr, "red") ;


	unset($lSql) ;

	$inArr['register_id'] = $_SESSION['sess_AID']  ;

	
	testing_dsp($inArr ) ;
	//exit;

	
	$iSql = makeInsertSqlbyArr($billDataTbl, $inArr);
	testing_dsp("[$teacher_seq] $iSql");



	$res = mysqli_query($cCon, $iSql) or errDsp(mysqli_error($cCon)); 

	//exit;

}
//mysqli_close($cCon);

exit;

	echo "
		<script>
			parent.childPnoti('등록 완료', '급여현황이 등록되었습니다. ', 'success', 1200) ;

			var myTimer = setTimeout(function() {
			  parent.document.location = './bill_new3.html';
			}, 1200);
		</script> ";


	exit;


exit;

/*
//== 배움터 중복 체크
$error_esti_str = "<b>* ".count($error_esti_mesage)."개의 배움터를 찾을수 없습니다.</b>"; ;
echo "<font color=#004646><b>* ".count($error_esti_mesage)."개의 배움터를 찾을수 없습니다.</b>";
foreach($error_esti_mesage as $k => $v)
{
	$v = str_replace("+82", "0", $v); 
	$v = str_replace("'", "", $v); 
	$v = str_replace("-", "", $v); 
	$v = str_replace(".", "", $v); 
	$v =  clearStr($v) ;
	
	echo $v;
	$error_esti_str = $error_esti_str. "". $v ;
}
echo "</font>";


/*
$success_str = "<b>* ".count($success_message)."개의 배움터가 등록었습니다.</b>"; ;
echo "<br><br><font color=#aa5500><b>* ".count($success_message)."명이 등록었습니다.</b>";
foreach($success_message as $k => $v)
{
	$v = str_replace("+82", "0", $v); 
	$v = str_replace("'", "", $v); 
	$v = str_replace("-", "", $v); 
	$v = str_replace(".", "", $v); 
	$v =  clearStr($v) ;

	echo $v;
	$success_str = $success_str. "". $v ;
}
echo "</font>";





$error_str = "<b>* ".count($error_message)."명의 강사/서포터즈가 등록되지 않았습니다.</b>"; ;
echo "<font color=#004646><b>* ".count($error_message)."명이 등록되지 않았습니다.</b>";
foreach($error_message as $k => $v)
{
	echo $v;
	$error_str = $error_str. "". $v ;
}
echo "</font>";
*/




//testing_dsp($success_str);

?>


<script>
	//parent.childPnoti600('입력성공', '<?=$success_str?>', 'success', 11000) ;
	//parent.childPnoti600('입력오류', '<?=$error_str?>', 'error', 11000) ;
	parent.childPnoti600('입력오류', '<?=$error_esti_str?>', 'warning', 11000) ;
	
</script>

<?
exit;
?>


<script>
	parent.childCall();  //== 보모창 완료 스티커 호출

	//parent.location.href = './teacherList.html' ;
</script>


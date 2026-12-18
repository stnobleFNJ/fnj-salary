<?php
//================================================================
// 소속별 급여명세서 엑셀 등록
//   data/급여명세서 수정/급여내역서Template (*).xlsx 3종(본사/과학관/화폐박물관)
//   을 부서(C열)로 판정해 소속별 열 매핑으로 23DB_bill_data 에 입력한다.
//   출력 템플릿: print_new/billPrint_dept.html 과 동일한 소속 분기.
//   신규 컬럼(s_night/s_holiday/s_work/s_lang)은 마이그레이션 선행 필요:
//   db/migrations/20261218_add_dept_allowance_columns.sql
//================================================================
$serverNameArr = explode("/",str_replace($_SERVER['DOCUMENT_ROOT'], "", __DIR__));
$serverName = $serverNameArr[1];

include_once $_SERVER['DOCUMENT_ROOT']."/$serverName/lib/define.html" ;
include_once ROOT_DIR."/lib/js.html" ;

ini_set("display_errors", 1);
error_reporting(E_ALL ^E_WARNING ^ E_NOTICE ^ E_DEPRECATED ^ E_USER_DEPRECATED);
header("Content-Type:text/html;charset=utf-8") ;
mysqli_query($cCon,"set names utf8;");
ini_set('memory_limit','512M');

$name = $_FILES["xlsFile"]["name"] ;
$filename = addTime2FileStr($name);
$uploadDir = "./xlsUpload/" ;
$uplaodFile = $uploadDir.$filename;
move_uploaded_file($_FILES['xlsFile']['tmp_name'], $uplaodFile);

require_once ROOT_DIR.'/PHPExcel/Classes/PHPExcel.php';

$allData = array();
try {
    $objPHPExcel = PHPExcel_IOFactory::load($uplaodFile);
    $objPHPExcel->setActiveSheetIndex(0);
    $activesheet = $objPHPExcel->getActiveSheet();
    $cntRow = $activesheet->getHighestRow();
    $cntCol = PHPExcel_Cell::stringFromColumnIndex(100 - 1);
    for($row = 3; $row <= $cntRow; $row++) {
        $rowData = $activesheet->rangeToArray("A".$row.":".$cntCol.$row, NULL, TRUE, FALSE);
        $allData[] = $rowData[0];
    }
} catch(exception $exception) {
    echo "<script>parent.childPnoti('파일읽기 실패', '파일을 읽는 중 오류가 발생하였습니다.', 'error', 2000) ;</script>";
    exit;
}

//== 소속별 엑셀 열 매핑 (bill_data 필드 => 엑셀 열 인덱스 c0..)
//   공통: c0 사번, c1 성명, c2 부서, c3 주민번호, c4 연락처, c5 입사일, c6 퇴사일, c7 직급
$COMMON = array(
    'emp_code'=>0, 'name'=>1, 'dept'=>2, 'ssn'=>3,
    'cellphone_ori'=>4, 'join_date'=>5, 'out_date'=>6, 'position'=>7,
);
$MAP = array(
    // 본사 (급여내역서Template (본사).xlsx)
    'head' => array(
        'working_day'=>8,'working_hour'=>9,'yj_hour'=>10,'yg_hour'=>11,'hy_hour'=>12,'sigup'=>13,
        's_ki'=>14,'e_time'=>15,'s_sik'=>16,'s_car'=>17,'research'=>18,'s_yj'=>19,
        's_night'=>20,'s_hy'=>21,'s_yg'=>22,'s_total'=>23,
        'd_so'=>24,'d_jiso'=>25,'d_kuk'=>26,'d_kun'=>27,'d_jang'=>28,'d_ko'=>29,
        'jungdo'=>30,'jungdoji'=>31,'d_total'=>32,'chain'=>33,
    ),
    // 과학관 (급여내역서Template (과학관).xlsx)
    'science' => array(
        'working_day'=>8,'working_hour'=>9,'yj_hour'=>10,'hy_hour'=>11,'sigup'=>12,
        's_ki'=>13,'e_time'=>14,'s_sik'=>15,'s_yj'=>16,'s_holiday'=>17,'s_hy'=>18,
        's_yg'=>19,'s_sang'=>20,'s_total'=>21,
        'd_so'=>22,'d_jiso'=>23,'d_kuk'=>24,'d_kun'=>25,'d_jang'=>26,'d_ko'=>27,
        'jungdoji'=>28,'d_total'=>29,'chain'=>30,
    ),
    // 화폐박물관 (급여내역서Template (화폐박물관).xlsx)
    'money' => array(
        'working_day'=>8,'working_hour'=>9,'hy_hour'=>10,'sigup'=>11,
        's_ki'=>12,'e_time'=>13,'s_work'=>14,'s_lang'=>15,'s_sik'=>16,'s_holiday'=>17,
        's_hy'=>18,'s_yg'=>19,'s_sang'=>20,'s_total'=>21,
        'd_so'=>22,'d_jiso'=>23,'d_kuk'=>24,'d_kun'=>25,'d_jang'=>26,'d_ko'=>27,
        'jungdoji'=>28,'d_total'=>29,'chain'=>30,
    ),
);

function billDeptGroup($dept) {
    if (strpos($dept, '화폐박물관') !== false) return 'money';
    if (strpos($dept, '과학관')     !== false) return 'science';
    return 'head';
}

//== 통계 리스트(부모) 입력
$insertArr = array(
    'title'=>$title, 'month'=>$month, 'bill_type'=>$bill_type,
    'file_name'=>$filename, 'total_cnt'=>count($allData),
    'register_id'=>$_SESSION['sess_AID'],
);
$iSql = makeInsertSqlbyArr($billTbl, $insertArr);
mysqli_query($cCon, $iSql) or errDsp(mysqli_error($cCon));
$insert_seq = mysqli_insert_id($cCon);

//== 행별 입력
foreach($allData as $arr) {
    $name = trim($arr[$COMMON['name']]);
    if (empty($name)) continue;  // 빈 행 건너뜀

    $dept  = trim($arr[$COMMON['dept']]);
    $group = billDeptGroup($dept);
    $map   = $MAP[$group];

    unset($inArr);
    $inArr = array();

    //== 공통 필드
    $inArr['bill_seq']  = $insert_seq ;
    $inArr['bill_type'] = $bill_type ;
    $inArr['month']     = $month ;
    $inArr['new_flag']  = "Y" ;
    $inArr['register_id'] = $_SESSION['sess_AID'] ;
    $inArr['dept']      = $dept ;
    $inArr['name']      = $name ;
    $inArr['emp_code']  = trim($arr[$COMMON['emp_code']]) ;
    $inArr['ssn']       = trim($arr[$COMMON['ssn']]) ;
    $cellphone_ori      = trim($arr[$COMMON['cellphone_ori']]) ;
    $inArr['cellphone_ori'] = $cellphone_ori ;
    $inArr['cellphone'] = getClearCP($cellphone_ori) ;
    $inArr['position']  = trim($arr[$COMMON['position']]) ;

    //== 입사일: 엑셀 시리얼(길이 5) 보정
    $join_date = trim($arr[$COMMON['join_date']]) ;
    if (strlen($join_date) == 5) {
        $join_date = ($join_date - 25569) * 86400 - 60*60*9 ;
        $join_date = date('Y-m-d', round($join_date*10)/10) ;
    }
    $inArr['join_date'] = $join_date ;
    $inArr['out_date']  = trim($arr[$COMMON['out_date']]) ;

    //== 소속별 금액/근태 필드
    foreach ($map as $field => $idx) {
        $inArr[$field] = isset($arr[$idx]) ? trim($arr[$idx]) : '' ;
    }

    $iSql = makeInsertSqlbyArr($billDataTbl, $inArr);
    mysqli_query($cCon, $iSql) or errDsp(mysqli_error($cCon));
}

echo "
    <script>
        parent.childPnoti('등록 완료', '소속별 급여명세서가 등록되었습니다.', 'success', 1200) ;
        var myTimer = setTimeout(function() {
            parent.document.location = './bill_new3.html';
        }, 1200);
    </script> ";
exit;
?>

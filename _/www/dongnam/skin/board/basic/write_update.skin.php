<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

$wr_8 = $wr_8_0.",".$wr_8_1.",".$wr_8_2.",".$wr_8_3.",".$wr_8_4.",".$wr_8_5.",".$wr_8_6.",".$wr_8_7.",".$wr_8_8.",".$wr_8_9.",".$wr_8_10;
sql_query(" update $write_table set wr_8 = '$wr_8' where wr_id = '$wr_id' ");

alert('고객의 소리에 접수가 완료되었습니다.', G5_URL);

?>
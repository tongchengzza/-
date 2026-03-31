<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

$cookie = 'b-user-id=99439d60-d554-99b1-3a63-a9d8f4f0de50; __sdid=AATanALyu2IsZig9bmsqpD8u3YxuN9LbP3qnQ2AjXdk/R655iuzz/aSEJj/YxmaMmcQ=; _UP_D_=pc; _UP_A4A_11_=wba2b179fcc4459e965428e023fe7342; __pus=c52ea03f4fe8e9fca418ebd112c503bfAASQYic5phgs0d7x5c1dnIoXxpNC5yvKdOE4JgCRKALJKjyJpuXmkq48LRmiTPA1Ec4JfjE4s/nrJ0GP5c/GvpMO; __kp=899cdb60-2409-11f1-900f-95ca8ebba9fd; __kps=AAS0H/aSBbCTeccm/FNRlj+F; __ktd=FXxuG3/rqbRRNCof7PeuRA==; __uid=AAS0H/aSBbCTeccm/FNRlj+F; xlly_s=1; __puus=6d721d79df29942e751e8ea6f0bc52b3AAR9U0d1Ys90DF7lOjrIasa3nZn2aFdE418o7LPItlaQAgM1jA1YikU0V39uLHn8IpALXnonO2uz1xnw0njXvrwW9W6oICLAnQlbCWGptOApstLzS14z+JLqaIwjfhVulFUAFKrRYKEg8Ani2tHI5/wVf9Y9mPw9GKWgUDIrhkND9J8nUaej2I8MISCMvW7C7dUrXEFCfIhb6lE/pnHtYWH5; isg=BGBg2PqzHWWwdaEbhgnC0HVqMW4yaUQz4HTardpxBnsO1QL_gniPwyqsaX3V5fwL; tfstk=gOJqYEXuKxHqRbgHYHXZa1m5c5XA3OuCod_1jhxGcZbcCjdwahtEDGTXjNRNrhQ0mchA718dbINcss2NzaYkc-_1nNqw5hOX7hnAjNYM7NOjNvtvDOBiRNkIdnIMCtj2_NfcEcjNm0smw0_HLOBiR4N7IsHFBERpsdBMq0S1fRqDSsVuZaIVSObcszVlxabGIF2Dq8jGxP4GSRmyqaIGINYGI0WlyGXGSFXiZV-Dj8SCimRCoDyt8_1V-nbzL3pPmGFvcaz0lLRPgw0VzR2MUi-iiHvULf_H9Z1CRUD73O-lbE_W-v2PE6RpfG8q3-XXZQpAhLgU5s8No6vPaXqy8t8NtKfzjRW5QZBPqpm_9a9PlFvVZDwF1TvCttASwq113M8MHEraIexWAKCJQ2zlWIsdEMtx38WHmGjPzPIokFp9gPVNigIPR0ozujOj8BMFnkNT6_Xd4wifc5FOigIPR0oz65Clyg7Ici1..';

$stmt = $pdo->prepare('UPDATE qf_conf SET conf_value = ? WHERE conf_key = ?');
$stmt->execute([$cookie, 'quark_cookie']);

echo "✅ 夸克 Cookie 已更新\n";
echo "影响行数: " . $stmt->rowCount() . "\n";

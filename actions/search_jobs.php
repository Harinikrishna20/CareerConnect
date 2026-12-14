<?php
declare(strict_types=1);
require_once __DIR__.'/../config/database.php';
header('Content-Type: application/json');
$q=trim((string)($_GET['q']??'')); $title=trim((string)($_GET['title']??'')); $company=trim((string)($_GET['company']??'')); $skills=trim((string)($_GET['skills']??'')); $location=trim((string)($_GET['location']??'')); $type=trim((string)($_GET['type']??'')); $experience=trim((string)($_GET['experience']??'')); $sort=($_GET['sort']??'recent')==='oldest'?'ASC':'DESC';
$availability=trim((string)($_GET['availability']??'available'));
$sql='SELECT j.*,c.logo_path AS company_logo FROM jobs j LEFT JOIN employers e ON e.user_id=j.employer_id LEFT JOIN companies c ON c.id=e.company_id WHERE 1=1';
if ($availability === 'expired') {
    $sql .= ' AND (j.status="Closed" OR j.deadline<CURDATE())';
} elseif ($availability === 'all') {
    // Include both open and expired listings.
} else {
    $sql .= ' AND j.status="Open" AND j.deadline>=CURDATE()';
}
$params=[];$types='';
if($q!==''){$sql.=" AND (j.title LIKE ? OR j.company_name LIKE ? OR j.skills LIKE ?)";foreach(range(1,3) as $_){$params[]='%'.$q.'%';$types.='s';}}
if($title!==''){$sql.=" AND j.title LIKE ?";$params[]='%'.$title.'%';$types.='s';}
if($company!==''){$sql.=" AND j.company_name LIKE ?";$params[]='%'.$company.'%';$types.='s';}
if($skills!==''){$sql.=" AND j.skills LIKE ?";$params[]='%'.$skills.'%';$types.='s';}
if($location!==''){$sql.=" AND j.location LIKE ?";$params[]='%'.$location.'%';$types.='s';}
if($type!==''){$sql.=" AND j.employment_type=?";$params[]=$type;$types.='s';}
if($experience!==''){$sql.=" AND j.experience_level=?";$params[]=$experience;$types.='s';}
$sql.=" ORDER BY j.posted_at $sort";
$stmt=$db->prepare($sql);
if($params){$stmt->bind_param($types,...$params);}
$stmt->execute();
$rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
echo json_encode(['jobs'=>$rows]);

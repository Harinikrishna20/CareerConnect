<?php
$title='Company Profile';require __DIR__.'/includes/header.php';$user=require_role('employer');require __DIR__.'/config/database.php';
$stmt=$db->prepare('SELECT u.name AS contact_name,u.email,u.mobile,e.designation,c.name AS company_name,c.website,c.address,c.description FROM users u JOIN employers e ON e.user_id=u.id LEFT JOIN companies c ON c.id=e.company_id WHERE u.id=?');
$stmt->bind_param('i',$user['id']);$stmt->execute();$profile=$stmt->get_result()->fetch_assoc();
$success=flash('success');
?>
<div class="page-heading"><div><span class="eyebrow">Organization</span><h1>Company profile</h1></div></div>
<?php if($success):?><div class="alert success"><?=e($success)?></div><?php endif;?>
<section class="form-card"><form method="post" action="/CareerConnect/actions/update_employer_profile.php"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<div class="form-grid">
<label>Contact name<input name="name" value="<?=e($profile['contact_name'])?>" required></label><label>Mobile<input name="mobile" value="<?=e($profile['mobile'])?>" required></label><label>Email<input value="<?=e($profile['email'])?>" disabled></label><label>Designation<input name="designation" value="<?=e($profile['designation'])?>"></label><label>Company name<input name="company_name" value="<?=e($profile['company_name'] ?? '')?>" required></label><label>Website<input type="url" name="website" value="<?=e($profile['website'])?>"></label><label class="wide">Address<textarea name="address"><?=e($profile['address'])?></textarea></label><label class="wide">Company description<textarea name="company_description" rows="6"><?=e($profile['description'])?></textarea></label>
</div><button class="button primary">Save company profile</button></form></section>
<?php require __DIR__.'/includes/footer.php'; ?>

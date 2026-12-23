<section class="page-head reveal"><p class="eyebrow">About the developers</p><h1>Built by a student team focused on faster campus food pickup.</h1><p>Our MVC project separates models, controllers, and views so the system is easy to expand with real database features later.</p></section>
<section class="team-grid">
  <?php foreach ([['Project Lead','Coordinates MVC structure and user flow'],['Frontend Developer','Designs responsive PHP views and interactions'],['Backend Developer','Builds controllers, session cart, and data models'],['QA Developer','Tests checkout, login, admin, and menu pages']] as $member): ?>
    <article class="team-card reveal"><div class="avatar"><?= strtoupper($member[0][0]) ?></div><h3><?= $member[0] ?></h3><p><?= $member[1] ?></p></article>
  <?php endforeach; ?>
</section>

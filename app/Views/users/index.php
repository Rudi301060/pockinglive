<h2 class="mb-4">Mitgliederverwaltung</h2>

<?php if (!empty($_SESSION['success'])): ?>

<div class="alert alert-success">
<?= $_SESSION['success']; ?>
</div>

<?php unset($_SESSION['success']); endif; ?>

<?php if (!empty($_SESSION['error'])): ?>

<div class="alert alert-danger">
<?= $_SESSION['error']; ?>
</div>

<?php unset($_SESSION['error']); endif; ?>

<div class="card">
<div class="card-body">

<table class="table">

<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>E-Mail</th>
<th>Benutzername</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<?php foreach ($users as $user): ?>

<tr>
<td><?= $user['id']; ?></td>

<td>
<?= htmlspecialchars($user['firstname']); ?>
<?= htmlspecialchars($user['lastname']); ?>
</td>

<td><?= htmlspecialchars($user['email']); ?></td>

<td><?= htmlspecialchars($user['username']); ?></td>

<td><?= htmlspecialchars($user['status']); ?></td>
</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>
</div>

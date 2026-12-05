<?php
$uri = service('uri');
$seg2 = $uri->getTotalSegments() >= 2 ? $uri->getSegment(2) : '';
?>
<nav class="main-header navbar navbar-expand-lg navbar-dark" style="background-color: #1f3a2e;">
  <div class="container">
    <a href="<?= base_url() ?>/admin" class="navbar-brand">
      <span class="brand-text font-weight-bold text-white">Bintang Timur</span>
    </a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarCollapse">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item">
          <a href="<?= base_url() ?>/admin" class="nav-link <?= $seg2 === '' ? 'active font-weight-bold' : '' ?>">Home</a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url() ?>/admin/soal" class="nav-link <?= $seg2 === 'soal' ? 'active font-weight-bold' : '' ?>">Soal</a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url() ?>/admin/soalsikapkerjamateri" class="nav-link <?= $seg2 === 'soalsikapkerjamateri' ? 'active font-weight-bold' : '' ?>">SK Materi</a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url() ?>/admin/soallatihan" class="nav-link <?= $seg2 === 'soallatihan' ? 'active font-weight-bold' : '' ?>">Soal Latihan</a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url() ?>/admin/soalsikapkerjalatihan" class="nav-link <?= $seg2 === 'soalsikapkerjalatihan' ? 'active font-weight-bold' : '' ?>">SK Latihan</a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url() ?>/admin/token" class="nav-link <?= $seg2 === 'token' ? 'active font-weight-bold' : '' ?>">Token</a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url() ?>/admin/users" class="nav-link <?= ($seg2 === 'users' || $seg2 === 'hasil') ? 'active font-weight-bold' : '' ?>">Users</a>
        </li>
      </ul>

      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a href="<?= base_url() ?>/login/logout" class="nav-link text-warning font-weight-semibold">
            <i class="fas fa-sign-out-alt mr-1"></i>Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

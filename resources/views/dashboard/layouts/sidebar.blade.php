<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">

    <!-- Dashboard -->
    <li class="nav-item">
      <a class="nav-link" href="/dashboard">
        <i class="fas fa-th menu-icon"></i>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>

    <!-- Loans Dropdown -->
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#loans-menu" aria-expanded="false" aria-controls="loans-menu">
        <div>
          <i class="fas fa-hand-holding-usd menu-icon"></i>
          <span class="menu-title">Loans</span>
        </div>
        <i class="fas fa-chevron-right menu-arrow"></i>
      </a>
      <div class="collapse" id="loans-menu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="{{ route('loan.create') }}">Add Loan</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.loan') }}">View Loans</a></li>
        </ul>
      </div>
    </li>

    <!-- Settings Dropdown -->
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#settings-menu" aria-expanded="false" aria-controls="settings-menu">
        <i class="fas fa-cog menu-icon"></i>
        <span class="menu-title">Setting</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="settings-menu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="{{route('account.settings')}}">Header</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('footer.page')}}">Footer</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('hero.page')}}">Hero-Section</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('emi.page')}}">EMI-Section</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('why.page')}}">Why-Section</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('about.page')}}">About-Section</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('process.page')}}">Process-Section</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('finance.page')}}">Finance</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('team.page') }}">Team Section</a></li>
        </ul>
      </div>
    </li>

  </ul>
</nav>

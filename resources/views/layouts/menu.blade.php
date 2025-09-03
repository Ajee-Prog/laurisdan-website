
<li class="treeview">
    <a href="#">
        <i class="fa fa-dashboard"></i> <span>General</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>
    <ul class="treeview-menu">


<li class="nav-item">
    <a href="{{ route('cclasses.index') }}"
       class="nav-link {{ Request::is('cclasses*') ? 'active' : '' }}">
        <i class="fa fa-edit"></i> <p>Cclasses</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('classrooms.index') }}"
       class="nav-link {{ Request::is('classrooms*') ? 'active' : '' }}">
        <i class="fa fa-edit"></i> <p>Classrooms</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('levels.index') }}"
       class="nav-link {{ Request::is('levels*') ? 'active' : '' }}">
        <i class="fa fa-edit"></i> <p>Levels</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('batches.index') }}"
       class="nav-link {{ Request::is('batches*') ? 'active' : '' }}">
        <i class="fa fa-edit"></i> <p>Batches</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('courses.index') }}"
       class="nav-link {{ Request::is('courses*') ? 'active' : '' }}">
        <i class="fa fa-edit"></i> <p>Courses</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('shifts.index') }}"
       class="nav-link {{ Request::is('shifts*') ? 'active' : '' }}">
        <i class="fa fa-edit"></i> <p>Shifts</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('falculties.index') }}"
       class="nav-link {{ Request::is('falculties*') ? 'active' : '' }}">
        <i class="fa fa-edit"></i> <p>Falculties</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('times.index') }}"
       class="nav-link {{ Request::is('times*') ? 'active' : '' }}">
        <i class="fa fa-edit"></i> <p>Times</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('attendances.index') }}"
       class="nav-link {{ Request::is('attendances*') ? 'active' : '' }}">
        <i class="fa fa-calendar"></i> <p>Attendances</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('academics.index') }}"
       class="nav-link {{ Request::is('academics*') ? 'active' : '' }}">
       <i class="fa fa-edit"></i>  <p>Academics</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('days.index') }}"
       class="nav-link {{ Request::is('days*') ? 'active' : '' }}">
        <i class="fa fa-edit"></i> <p>Days</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('classAssignings.index') }}"
       class="nav-link {{ Request::is('classAssignings*') ? 'active' : '' }}">
        <i class="fa fa-edit"></i> <p>Class Assignings</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('schedulings.index') }}"
       class="nav-link {{ Request::is('schedulings*') ? 'active' : '' }}">
        <i class="fa fa-edit"></i> <p>Schedulings</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('transactions.index') }}"
       class="nav-link {{ Request::is('transactions*') ? 'active' : '' }}">
        <i class="fa fa-envelope"></i> <p>Transactions</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('admissions.index') }}"
       class="nav-link {{ Request::is('admissions*') ? 'active' : '' }}">
        <i class="fa fa-user"></i> <p>Admissions</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('roles.index') }}"
       class="nav-link {{ Request::is('roles*') ? 'active' : '' }}">
        <i class="fa fa-edit"></i> <p>Roles</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('teachers.index') }}"
       class="nav-link {{ Request::is('teachers*') ? 'active' : '' }}">
        <i class="fa fa-user-circle"></i> <p>Teachers</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('users.index') }}"
       class="nav-link {{ Request::is('users*') ? 'active' : '' }}">
       <i class="fa fa-user"></i>
        <p>Users</p>
    </a>
</li>

</ul>

</li>





<!-- <li class="treeview">
    <a href="#">
        <i class="fa fa-dashboard"></i>
        <span>General</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>
    <ul class="treeview-menu">
</li> -->



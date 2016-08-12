<div id="marker-wrapper" style="top: 80px">
    <div id="marker-box">
        <ul id="marker-list">
			<li class="marker-item"><a href="users.php?showData=1">Aktivni<a></li>
            <li class="marker-item"><a href="users.php?showData=2">Neaktivni<a></li>
            <?php if($user->admin == 1) echo '<li><button id="new-user-btn">Novi korisnik</button></li>'; ?>
            <li><input type="search" id="search-box" placeholder="Pretraži..." onclick="resetTable(this.value)" onkeyup="searchTable(this.value)"></li>
        </ul>
    </div>
</div>
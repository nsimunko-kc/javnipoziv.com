<div id="marker-wrapper">
    <div id="marker-box">
        <ul id="marker-list" data-uid="<?php echo $user->id; ?>" data-archive="<?php echo (isset($_GET['showData'])?($_GET['showData']=='1'?'1':'2'):'1'); ?>">
            <li class="marker-item active">Novi poziv</li>
            <li class="marker-item">Pregledan poziv</li>
            <li class="marker-item">Za slanje ponuda</li>
            <li class="marker-item">Ponuda poslana</li>
            <li class="marker-item">Ponuda potvrđena</li>
            <li class="marker-item">Ponuda odbijena</li>
            <?php if($user->admin == 1) echo '<li><button id="new-offer-btn">Nova ponuda</button></li>'; ?>
            <li><input type="search" placeholder="Pretraži..." onclick="resetTable(this.value)" title="Upišite traženi pojam i pritisnite Enter" ></li>
        </ul>
    </div>
</div>
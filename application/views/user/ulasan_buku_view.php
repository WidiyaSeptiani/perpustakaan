<?php $announce = $this->session->flashdata('announce'); ?>
<?php if(!empty($announce)): ?>
    <div class="alert alert-success alert-dismissible" style="border-radius:8px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $announce ?>
    </div>
<?php endif; ?>

<!-- Info Buku -->
<div class="panel-card" style="margin-bottom:20px;">
    <div style="display:flex; gap:16px; align-items:center;">
        <?php $cover = isset($buku->COVER) && $buku->COVER ? $buku->COVER : 'no-image.png'; ?>
        <img src="<?php echo base_url()?>assets/images/upload/buku/<?php echo $cover ?>"
             onerror="this.src='<?php echo base_url()?>assets/images/upload/buku/no-image.png'"
             style="height:80px; width:60px; object-fit:cover; border-radius:6px; flex-shrink:0;">
        <div>
            <h5 style="font-weight:700; color:#1a1a2e; margin:0 0 4px;"><?php echo $buku->TITLE ?></h5>
            <p style="font-size:13px; color:#888; margin:0;"><?php echo $buku->AUTHOR ?> &bull; <?php echo $buku->PUBLISHER ?></p>
        </div>
    </div>
</div>

<!-- Form Ulasan -->
<div class="panel-card" style="margin-bottom:20px;">
    <h5 style="margin-bottom:16px;">Tulis Ulasan Anda</h5>
    <form method="post" action="<?php echo base_url()?>user/ulasan">
        <input type="hidden" name="id_buku" value="<?php echo $buku->ID_BUKU ?>">

        <!-- Rating bintang interaktif -->
        <div class="form-group">
            <label style="font-size:13px; font-weight:600; color:#555; display:block; margin-bottom:8px;">Rating</label>
            <div id="star-rating" style="display:flex; gap:6px; margin-bottom:4px;">
                <?php for($i=1;$i<=5;$i++): ?>
                <span class="star" data-val="<?php echo $i ?>"
                      style="font-size:32px; cursor:pointer; color:#ddd; transition:color .15s;">&#9733;</span>
                <?php endfor; ?>
            </div>
            <input type="hidden" name="rating" id="rating-val" value="5">
            <small class="text-muted" id="rating-label">Pilih bintang</small>
        </div>

        <div class="form-group">
            <label style="font-size:13px; font-weight:600; color:#555;">Ulasan</label>
            <textarea name="ulasan" class="form-control" rows="4"
                placeholder="Bagikan pengalaman Anda membaca buku ini..." required
                style="border-radius:8px; resize:vertical;"></textarea>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" name="kirim_ulasan" value="1" class="btn btn-primary">
                <i class="fa fa-paper-plane"></i> Kirim Ulasan
            </button>
            <a href="<?php echo base_url()?>user/peminjaman" class="btn btn-default">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>

<!-- Ulasan lain -->
<?php if(!empty($ulasanList)): ?>
<div class="panel-card">
    <h5 style="margin-bottom:16px;">Ulasan Pembaca Lain</h5>
    <?php foreach($ulasanList as $u): ?>
    <div style="border-bottom:1px solid #f0f0f0; padding:12px 0;">
        <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
            <span style="font-weight:600; font-size:14px; color:#333;"><?php echo $u->FULL_NAME ?></span>
            <span style="font-size:12px; color:#aaa;"><?php echo date('d M Y', strtotime($u->TGL_ULASAN)) ?></span>
        </div>
        <div style="color:#f59e0b; font-size:18px; margin-bottom:4px;">
            <?php for($i=1;$i<=5;$i++) echo $i<=$u->RATING ? '★' : '☆'; ?>
        </div>
        <p style="font-size:13px; color:#555; margin:0;"><?php echo htmlspecialchars($u->ULASAN) ?></p>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<script>
var labels = ['','Sangat Buruk','Buruk','Cukup','Bagus','Sangat Bagus'];
var stars  = document.querySelectorAll('.star');
var input  = document.getElementById('rating-val');
var label  = document.getElementById('rating-label');

function setStars(val){
    stars.forEach(function(s){
        s.style.color = parseInt(s.dataset.val) <= val ? '#f59e0b' : '#ddd';
    });
    input.value = val;
    label.textContent = labels[val];
}

setStars(5); // default 5 bintang

stars.forEach(function(s){
    s.addEventListener('mouseover', function(){ setStars(parseInt(this.dataset.val)); });
    s.addEventListener('click',     function(){ setStars(parseInt(this.dataset.val)); });
});

document.getElementById('star-rating').addEventListener('mouseleave', function(){
    setStars(parseInt(input.value));
});
</script>

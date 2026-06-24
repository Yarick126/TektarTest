<?php
    $amount = 4;
    if(isset($_GET['amount'])){
        $amount = $_GET['amount'];
    }
?>
<div class="news-preview" >
    <img src=<?="images/" . $data[1]["image"]?> alt="#">
    <div class="news-preview-title">
        <h2><?=$data[1]["title"]?></h2>
        <p><?=$data[1]["announce"]?></p>
    </div>
</div>
<div class="news-list">
            <h3 class="news-title">Новости</h3>
            <div class="news-items">
                <?php foreach($data[0] as $elem):?>
                    <article class="news-item" id="<?=$elem["ID"]?>">
                        <span class="news-date"><?=$elem["DATE"]?></span>
                        <div class="item-text">
                            <h4 class="items-title"><?=$elem["TITLE"]?></h4>
                            <?=trim($elem["SHORT_DESC"])?>
                        </div>
                        <a href=<?="news.php?id=" . $elem["ID"]?> class="items-button">
                            <span>ПОДРОБНЕЕ</span>  
                            <svg width="26" height="15" viewBox="0 0 26 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M25.707 8.07112C26.0975 7.6806 26.0975 7.04743 25.707 6.65691L19.343 0.292948C18.9525 -0.0975769 18.3193 -0.0975769 17.9288 0.292947C17.5383 0.683472 17.5383 1.31664 17.9288 1.70716L23.5857 7.36402L17.9288 13.0209C17.5383 13.4114 17.5383 14.0446 17.9288 14.4351C18.3193 14.8256 18.9525 14.8256 19.343 14.4351L25.707 8.07112ZM-8.74228e-08 8.36401L24.9999 8.36402L24.9999 6.36402L8.74228e-08 6.36401L-8.74228e-08 8.36401Z" fill="currentColor"/>
                            </svg>
                        </a>
                    </article>
                <?php endforeach;?>
            </div>
            <div class="page_buttons">
                <?php 
                $count = ceil($data[2]['COUNT(*)']/4);
                for($i = 1; $i<= $count; $i++):?>
                    <?php if(ceil($amount/4) == $i):?>
                        <a href='' class="page-button active"><?=$i?></a>
                    <?php else:?>
                        <a href="<?='index.php?amount=' . $i * 4?>" class="page-button"><?=$i?></a>
                    <?php endif;?>
                <?php endfor;?>
                <?php if($amount<$data[2]['COUNT(*)']):?>
                    <a href="<?='index.php?amount=' . $amount + 4?>" class="right-arrow">
                        <svg width="17" height="15" viewBox="0 0 17 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 6.36401C0.447715 6.36401 -4.82823e-08 6.81173 0 7.36401C4.82823e-08 7.9163 0.447715 8.36401 1 8.36401L1 6.36401ZM16.466 8.07112C16.8565 7.68059 16.8565 7.04743 16.466 6.65691L10.102 0.292945C9.7115 -0.0975793 9.07834 -0.0975792 8.68781 0.292945C8.29729 0.68347 8.29729 1.31663 8.68781 1.70716L14.3447 7.36401L8.68781 13.0209C8.29729 13.4114 8.29729 14.0446 8.68781 14.4351C9.07834 14.8256 9.7115 14.8256 10.102 14.4351L16.466 8.07112ZM1 8.36401L15.7589 8.36401L15.7589 6.36401L1 6.36401L1 8.36401Z" fill="currentColor"/>
                        </svg>
                    </a>
                <?php endif;?>
            </div>
</div>


<?php
//----------------------------------
//------------ Flexisite -----------
//- Christian DEWAELE - 11/04/2025 -
//- Christian DEWAELE - 11/04/2025 -
//- contact : flexisite@gmail.com  -
//----------------------------------

// --- Mua Hàng Thông Minh. -- sieu thi --

if (isset($_GET['exit_page'])) { $exit_page = $_GET['exit_page']; } else { $exit_page ="binh-chon.html?msg='.$msg.'"; }

// pas de connection -- redirection
//if (!isset($_SESSION["vs_client"]) and !isset($_SESSION["vs_clt_id"]) and !isset($_SESSION["vs_key"])) { header('Location: connection.html'); }

if ($lg == "vi") { $page_produit = "$lg/binh-chon-top-tot-nhat-sieu-thi.html"; }
elseif ($lg =="en") { $page_produit = "$lg/binh-chon-top-tot-nhat-sieu-thi.html"; }
else { $page_produit = "$lg/binh-chon-top-tot-nhat-sieu-thi.html";}

if ($lg == "vi") { $page_devis = ""; }
elseif ($lg =="en") { $page_devis = ".html"; }
else { $page_devis = "#.html"; }

$date = new DateTime();
$date_mysql = $date->format('Y-m-d');
$date_fr = $date->format('d/m/Y');

if (isset($_GET['pag'])) { $pag = $_GET['pag']; } else { $pag ="1"; }
// choix de l'affichage : en ligne ou grille	
if (isset($_GET['s'])) { $style = $_GET['s']; } else { $style = "style_2"; } 
// choix de l'affichage en fonction de l'ordre de trie
if (isset($_GET['o'])) { $order = $_GET['o']; } else { $order = "date_modif"; }
$ord = "DESC";
if ( $order == "price" ) { $ord = "ASC"; $order = "price"; }
if ( $order == "titre" ) { $ord = "ASC"; } 
if ( $order == "price2" ) { $order = "price"; }

if (isset($_GET['cat'])) { $cat_id = $_GET['cat']; } else { $cat_id = 584; }

if (isset($_POST['prov']) AND $_POST['prov'] !="") { $prov = $_POST['prov']; }
if (isset($_GET['prov']) ) { $prov = $_GET['prov']; $r_cat = $r_cat." AND prov_id = $prov"; }

// choix en fonction du prix
if (isset($_GET['price']) AND $_GET['price'] !="") {
	$price =  $_GET['price'];
	$price1 = intval(substr($price,0,5))*100000;
	$price2 = intval(substr($price,6,5))*100000;
	//echo "price 1 : $price1 and price2 : $price2";
	if ($price2 == "99999") { $price2 = 999999999999999; }
	$r_cat = " AND (price >= $price1 AND  price <= $price2)"; 
}
// choix en fonction de la marque
$br="";
if (isset($_GET['br']) AND $_GET['br']!="") {
	$br =  $_GET['br'];
	$r_cat .= " AND brand = \"$br\"";
}
// requet en cas de recherche sur un mot
$search="";
if (isset ($_GET['search'])) {
	$search =  $_GET['search'];
	$r_cat .= " AND titre LIKE \"%$search%\"";
}

    // Récupérer les magasins
    //$sqlMagasins = $bdd->query('SELECT art_id, titre FROM flex_shop_art WHERE page_id = 403 '.$r_cat.' ');
	$sqlMagasins = $bdd->query('SELECT art_id, titre FROM flex_shop_art WHERE art_id = '.$cat_id.' ');
    $magasins = [];
    while($row = $sqlMagasins->fetch(PDO::FETCH_ASSOC)) {
        $magasins[$row["art_id"]] = $row["titre"];
    }

// affichage de la base de donnée "flex_page"
$reponse = $bdd->query('SELECT keywords,description,titre FROM flex_pages WHERE page_id='.$page.' ');

// On affiche chaque entrée une à une
while ($donnees = $reponse->fetch())
	{
		$page_keywords['fr'] = $page_keywords['en'] = $page_keywords['vi'] = $donnees['keywords'] ; 
		$page_description['vi'] = $page_description['en'] = $page_description['fr'] =  $donnees['description'];
		$page_title['fr'] =	$page_title['en'] = $page_title['vi'] = $donnees['titre'];
	}

// req affichage menu   
$reponse2 = $bdd->query('SELECT * FROM flex_shop_art WHERE site_id='.$cpt.' AND lg="'.$lg.'" AND visible ="O"  AND page_id = 403  ORDER BY titre');

while ($donnees2 = $reponse2->fetch())
	{
		// liste des champs de la base de donnée
		if (isset($_GET['cat'])) { $var_1 = $_GET['cat']; } else { $var_1=""; }
		if ( $donnees2['art_id'] == $var_1 ) { $cat_titre = $donnees2['titre']; } else { $cat_titre = ""; }
		$cat_list ["".$donnees2['art_id'].""] = $donnees2['titre'] ;
	}
$page_title['fr'] = $page_title['en'] = $page_title['vi'] = $cat_list ["$cat_id"];

// ===================================================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupérer les valeurs des critères envoyées par le formulaire
    $criteria = [
        'Qualité des produits' => isset($_POST['product_quality']) ? $_POST['product_quality'] : null,
        'Politique de prix' => isset($_POST['pricing']) ? $_POST['pricing'] : null,
        'Service client' => isset($_POST['customer_service']) ? $_POST['customer_service'] : null,
        'Propreté' => isset($_POST['cleanliness']) ? $_POST['cleanliness'] : null,
        'Disposition' => isset($_POST['layout']) ? $_POST['layout'] : null,
        'Emplacement' => isset($_POST['location']) ? $_POST['location'] : null,
        'Expérience d\'achat' => isset($_POST['shopping_experience']) ? $_POST['shopping_experience'] : null,
        'Engagement environnemental' => isset($_POST['environment_commitment']) ? $_POST['environment_commitment'] : null,
        'Programme de fidélité' => isset($_POST['loyalty_program']) ? $_POST['loyalty_program'] : null,
    ];
    $art_id = $_POST['art_id'];
    $note = $_POST['note'];
    $id_clt = $_SESSION["vs_clt_id"];

    // Calculer la somme et compter les critères valides (pour éviter les valeurs nulles)
    $sum = 0;
    $count = 0;
    $giatot_poll = 0;
    foreach ($criteria as $criterion => $value) {
        if ($value !== null && is_numeric($value)) {
            $giatot_poll .= $value;
            $sum += $value;
            $count++;
        }
    }

    // Calculer la moyenne
    $average = $count > 0 ? $sum / $count : 0;

    // Convertir la moyenne en une note sur 5
    $score_on_5 = ($average / 9) * 5; // Échelle de 1-9 convertie en 1-5

    // Arrondir la note sur 5 à l'unité la plus proche
    $score_on_5_rounded = round($score_on_5);

    // Afficher les données collectées et la moyenne

    /*echo "<h2>Résultats soumis :</h2>";
    foreach ($criteria as $criterion => $value) {
        echo "<p>$criterion : " . ($value !== null ? $value : 'Non soumis') . "</p>";
    }
    echo "<h3>Moyenne des notes : " . number_format($average, 2) . "</h3>";
    echo "<h3>Moyenne des notes (sur 9) : " . number_format($average, 2) . "</h3>";
    echo "<h3>Note finale (sur 5) : " . number_format($score_on_5, 2) . "</h3>";
    echo "<h3>Note finale (sur 5) : $score_on_5_rounded</h3>";*/

    // Récupérer la valeur actuelle de `rating` pour cet articl
    $query = $bdd->prepare("SELECT rating FROM flex_shop_art WHERE art_id = :art_id");
    $query->execute(['art_id' => $art_id]);
    $result = $query->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        $current_rating = $result['rating'];
        if ($current_rating === null || $current_rating === 0) {
            $current_rating = 5;
        }

        // Calculer la nouvelle moyenne
        $new_rating = ($current_rating + $score_on_5_rounded) / 2;

        // Mettre à jour le vote dans la base de données giatot_poll

        // Vérifie s’il existe déjà une ligne pour ce couple id_shop + id_clt
        $check = $bdd->prepare("SELECT COUNT(*) FROM giatot_poll WHERE id_shop = :id_shop AND id_clt = :id_clt");
        $check->execute([
            'id_shop' => $art_id,
            'id_clt'  => $id_clt
        ]);

        $exists = $check->fetchColumn();

        if ($exists) {
            // Une ligne existe déjà : on met à jour
            $query = $bdd->prepare("
                UPDATE giatot_poll 
                SET poll = :poll, date = :date, note = :note
                WHERE id_shop = :id_shop AND id_clt = :id_clt
            ");
        } else {
            // Aucune ligne pour ce couple : on insère
            $query = $bdd->prepare("
                INSERT INTO giatot_poll (id_shop, id_clt, poll, date, note)
                VALUES (:id_shop, :id_clt, :poll, :date, :note)
            ");
        }

        $query->execute([
            'id_shop' => $art_id,
            'id_clt'  => $id_clt,
            'poll'    => $giatot_poll,
            'date'    => $date_mysql,
            'note'    => $note
        ]);

        // Mettre à jour la valeur de `rating` dans la base de données flex_shop_art
        $update = $bdd->prepare("UPDATE flex_shop_art SET rating = :new_rating WHERE art_id = :art_id");
        $update->execute([
            'new_rating' => $new_rating,
            'art_id' => $art_id
        ]);

        $msg ="Đánh giá của bạn đã được ghi nhận.<br>Cảm ơn bạn đã tham gia";
        header('Location: binh-chon-top-tot-nhat-sieu-thi.html?msg='.$msg.'&cat='.$art_id.'');
    }
}

// ===================================================================

$content['content'] ="
<div id=\"content\">
	<div id=\"bloc\">
    <h1>".$magasins ["$cat_id"]."</h1>
		<div id=\"bloc_100\" style=\"width:98%; flex: none; display: block; flex-wrap: unset;\">
            <div id=\"col_3\"></div>
            <div id=\"col_2\" style=\"display:none\"></div>
                <!--div id=\"col_1b\">
                <div id=\"col_1\"-->
                <div class=\"big center\" >$msg</div>
                	<!-- search bar -->
                    <div id=\"search_bar\">
                    <div id=\"search_bar_g\" style=\"text-align:left\">
                    <FORM action=\"#\" name=\"select\" id=\"select\">
                        <label for=\"cat\">Chọn một siêu thị từ danh sách </label>
                        <SELECT name=\"cat\" size=\"1\" style=\"text-align:left\" onChange=\"location = this.options[this.selectedIndex].value;\">
                            <OPTION value=\"$page_produit?br=$br&lg=$lg&s=$style&o=$order\">&mdash; ".SHOP_14." &mdash;</OPTION>
                            <OPTION style=\"color:blue\" value=\"$page_produit?br=$br&lg=$lg&s=$style&o=$order\">".SHOP_15."</OPTION>";
                            // liste des champs de la base de donnée des catégories
                            if (isset($_GET['cat'])) { $cat_selected = $_GET['cat']; } else { $cat_selected = "";}
                            foreach ($cat_list as $cat => $category)  {
                                if ($cat == $cat_selected) {
                                    $content['content'].="<OPTION value=\"$page_produit?br=".$br."&cat=$cat&lg=$lg&s=$style&o=$order\" selected>$category</OPTION>";
                                }
                                else {
                                    $content['content'].="<OPTION value=\"$page_produit?br=".$br."&cat=$cat&lg=$lg&s=$style&o=$order\">$category</OPTION>";
                                }
                            }
                        $content['content'] .="</SELECT> và bỏ phiếu bằng cách di chuyển thanh trượt từ 1 đến 9.
                    </FORM>
                    </div>
                    </div>
           <br class=\"return\"><br>";

            $magasin = $magasins[$cat_id];
			$filename = "images/shop/$cat_id-cover.webp";
			$photo = "themes/$theme/imgs/no-pic.jpg";
			if (file_exists($filename)) { $photo = $filename; }

           // Récupérer la valeur de poll et note pour ce magasin et ce client              
            $select = $bdd->prepare("SELECT poll, note FROM giatot_poll WHERE id_shop = :id_shop AND id_clt = :id_clt LIMIT 1");
            $select->execute([
                'id_shop' => $cat_id,
                'id_clt'  => $_SESSION["vs_clt_id"]
            ]);

            $result = $select->fetch(PDO::FETCH_ASSOC);

            if ($result && isset($result['poll'])) {
                // Si une valeur a été trouvée, on la découpe en tableau de 9 chiffres
                $poll_array = str_split(str_pad($result['poll'], 9, '0', STR_PAD_LEFT));
                $note = $result['note'];
            } else {
                // Aucune valeur : on crée un tableau de 9 fois "5" et note vide
                $poll_array = array_fill(0, 9, '5');
                $note = null;
            }

            $poll_labels = [
				'product_quality' => [
					'label' => 'Chất lượng sản phẩm <br>(Product Quality)',
					'value' => $poll_array[0]
				],
				'pricing' => [
					'label' => 'Giá cả và khuyến mãi <br>(Pricing & Promotions)',
					'value' => $poll_array[1]
				],
				'customer_service' => [
					'label' => 'Dịch vụ khách hàng <br>(Customer Service)',
					'value' => $poll_array[2]
				],
				'cleanliness' => [
					'label' => 'Sự sạch sẽ và vệ sinh <br>(Cleanliness & Hygiene)',
					'value' => $poll_array[3]
				],
				'layout' => [
					'label' => 'Sắp xếp và dễ tiếp cận <br>(Layout & Accessibility)',
					'value' => $poll_array[4]
				],
				'location' => [
					'label' => 'Vị trí và tiện ích <br>(Location & Amenities)',
					'value' => $poll_array[5]
				],
				'shopping_experience' => [
					'label' => 'Trải nghiệm mua sắm <br>(Shopping Experience)',
					'value' => $poll_array[6]
				],
				'environment_commitment' => [
					'label' => 'Cam kết bảo vệ môi trường và xã hội <br>(Environmental & Social Responsibility)',
					'value' => $poll_array[7]
				],
				'loyalty_program' => [
					'label' => 'Chương trình khách hàng thân thiết <br>(Loyalty Program)',
					'value' => $poll_array[8]
				]
			];
 
            $content['content'] .="
            <article>
            
				<div class=\"bloc_account\" style=\"display: flex; flex-direction: row-reverse; align-items: flex-start; flex: 0 0 98%; box-sizing: border-box;\">
					<img src=\"".$photo."\" style=\"width:120px;\" alt=\"$magasin\">
					<div style=\"flex: 1;\">
						<h2 style=\"margin:0\">Sự khảo sát</h2>
						Supermarket : $magasin<br>
						Date : $date_fr<br>
					</div>
				</div>
            <div id=\"poll\">
            <form  action=\"$lg/binh-chon-top-tot-nhat-sieu-thi.html\" method=\"POST\">";
            $counter = 1;
            foreach ($poll_labels as $key2 => $poll) {
                $content['content'] .= "
                <div class=\"poll\">
                    <img src=\"themes/$theme/imgs/poll-$counter.webp\" alt=\"Produit\" style=\"width: 40px; height: 40px; margin-right: 10px;\">
                    <label for=\"$key2\" style=\"margin-right: 10px;\">$poll[label]:</label>
                    <input type=\"range\" id=\"$key2\" name=\"$key2\" min=\"1\" max=\"9\" step=\"1\" value=\"$poll[value]\" style=\"width: 200px; appearance: none; background-color: #f4f4f4;\">
                    <span id=\"{$key2}_value\">$poll[value]</span>
                </div>";
                $counter++;
            }
            $content['content'] .="
            <div class=\"poll\">
                <label for=\"note\" style=\"margin-right: 10px;\">Nhận xét:</label>
                <textarea id=\"note\" name=\"note\" rows=\"4\" cols=\"70\" style=\"width: 300px;\">$note</textarea>
            </div>    
            <input type=\"hidden\" id=\"art_id\" name=\"art_id\" value=\"$cat_id\">
            <p class=\"center\"><INPUT type=\"submit\" id=\"submit_form\" name=\"submit_form\" value=\"Gửi (Submit)\" class=\"bouton\"></p>
            </form>
        </div>
        </article>
        <p>&nbsp;</p>
        <p>&nbsp</p>
		</div>
		</div>
	</div>
</div>

<script>
;( function( $ ) {

	$( '.swipebox' ).swipebox();

} )( jQuery );
</script>

<script>
  // Mise à jour dynamique des valeurs
  const sliders = document.querySelectorAll('input[type=\"range\"]');
  sliders.forEach(slider => {
    const span = document.getElementById(slider.id + '_value');
    slider.oninput = function() {
      span.textContent = slider.value;
    }
  });
</script>

<style>
  #poll span { font-size:2em; color:orange; margin-left:10px }
</style>
";

$content['fr'] = $content['en'] = $content['vi'] = $content['content'];

?>
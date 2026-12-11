<?php
$lang = $_GET['lang'] ?? 'en';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title>Documentation – Travel Canada Explorer</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .card-doc {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }
        .card-doc h2 {
            margin-top: 1.5rem;
        }
        .card-doc h3 {
            margin-top: 1rem;
        }
        .reference-dropdown {
            margin-top: 1rem;
        }
        .reference-title {
            background-color: #4a6fa5;
            color: white;
            padding: 10px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            text-align: left;
        }
        .reference-content {
            display: none;
            margin-top: 8px;
            padding: 10px 14px;
            background-color: #f1f1f1;
            border-radius: 6px;
        }
        .reference-content ul {
            list-style: disc;
            padding-left: 20px;
        }
        .reference-content a {
            color: #2a4d7c;
            text-decoration: none;
            font-weight: bold;
        }
        .reference-content a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
<header>
    <nav>
        <a href="index.php?lang=<?php echo $lang; ?>">
            <?php echo ($lang == 'en') ? 'Home' : 'Accueil'; ?>
        </a>

        <a href="contact.php?lang=<?php echo $lang; ?>">
            <?php echo ($lang == 'en') ? 'Contact Us' : 'Contactez-nous'; ?>
        </a>

        <a href="documentation.php?lang=<?php echo $lang; ?>">
            Documentation
        </a>

        <a href="documentation.php?lang=<?php echo ($lang == 'en') ? 'fr' : 'en'; ?>">
            <?php echo ($lang == 'en') ? 'Français' : 'English'; ?>
        </a>
    </nav>
</header>

<main>
    <h1>Documentation</h1>

    <div class="card-doc">
        <h2><p>Note! only Alberta and British Columbia has destinations from Categories. My main motive is to implement grid system and insert data from database. Other provinces only have category page, not destination</p></h2>
        <!-- 1. Purpose -->
        <h2>1. Purpose of the Website</h2>
        <p>
            Travel Canada Explorer is a bilingual (English/French) website that allows users to explore Canadian provinces,
            view travel categories, browse destinations, and contact the site owner. All content is dynamically loaded from
            a MySQL database, and the contact form stores submissions securely.
        </p>

        <!-- 2. How to Use -->
        <h2>2. How to Use the Website</h2>
        <ul>
            <li><strong>Home Page:</strong> Browse Canadian provinces. Click any province card to view its categories.</li>
            <li><strong>Categories Page:</strong> Shows travel categories for the selected province.</li>
            <li><strong>Destinations Page:</strong> Displays detailed destinations with images and descriptions.</li>
            <li><strong>Contact Page:</strong> Fill out the bilingual contact form. All submissions are saved to the database.</li>
            <li><strong>Language Switcher:</strong> Switch between English and French using the navigation bar.</li>
        </ul>

        <!-- 3. Features Implemented -->
        <h2>3. Features Implemented (For Grading)</h2>
        <ol>
            <li>
                <h3>Bilingual Website (English &amp; French)</h3>
                <p>
                    All pages support <code>?lang=en</code> or <code>?lang=fr</code>. Text changes dynamically based on
                    the selected language.
                </p>
            </li>

            <li>
                <h3>Database Integration (MySQL)</h3>
                <ul>
                    <li>Provinces loaded from database</li>
                    <li>Categories loaded from database</li>
                    <li>Destinations loaded from database</li>
                    <li>Contact form submissions saved to database</li>
                </ul>
            </li>

            <li>
                <h3>Client-Side Validation (jQuery Validate)</h3>
                <p>The contact form uses jQuery Validate for:</p>
                <ul>
                    <li>Required fields</li>
                    <li>Email format checking</li>
                    <li>Minimum message length</li>
                    <li>Custom error class <code>.myError</code></li>
                </ul>
            </li>

            <li>
                <h3>Server-Side Validation (PHP)</h3>
                <p>PHP validates:</p>
                <ul>
                    <li>Last name</li>
                    <li>First name</li>
                    <li>Email (regex)</li>
                    <li>Message length</li>
                </ul>
                <p>Bilingual error messages are displayed under each field.</p>
            </li>

            <li>
                <h3>JavaScript Functionality</h3>
                <p>
                    A collapsible "About this form" section is implemented using JavaScript. It is keyboard accessible and
                    improves usability.
                </p>
            </li>

            <li>
                <h3>CSS Animation</h3>
                <p>
                    The background uses a smooth animation created with CSS keyframes to give the site a modern, dynamic feel.
                </p>
            </li>
        </ol>

        <!-- 4. Input Validation -->
        <h2>4. Input Validation</h2>
        <p>
            The contact form combines client-side and server-side validation to ensure data quality and security.
            jQuery Validate handles immediate feedback, while PHP re-validates all fields before inserting into the database.
        </p>

        <!-- 5. Accessibility -->
        <h2>5. Accessibility Considerations</h2>
        <p>
            The site includes descriptive <code>alt</code> attributes for all images, clear headings, and labels for form
            fields. The language switcher and navigation are keyboard accessible, and error messages are displayed near
            the relevant inputs.
        </p>

        <!-- 6. Credits -->
        <h2>6. Credits</h2>
        <ul>
            <li>Provinces, categories, and destinations: custom database content.</li>
            <li>jQuery and jQuery Validate: used for client-side validation.</li>
            <li>PHP and MySQL: used for server-side logic and data storage.</li>
        </ul>

        <!-- 7. AI-Generated Code Contributions -->
        <h2>7. AI-Generated Code Contributions</h2>
        <p>
            During the development of <strong>Travel Canada Explorer</strong>, I used AI to help me write and debug several
            advanced code segments that were not covered in class. Below is a list of specific code snippets that AI
            generated for me, along with explanations of how they improved the project.
        </p>

        <ol>
            <li>
                <h3>Advanced Email Validation (PHP Regex)</h3>
                <p>
                    AI provided a complete and corrected regular expression for validating email addresses, replacing a broken
                    version caused by accidental metadata insertion.
                </p>
                <pre><code>
$email_pattern = "/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/";
                </code></pre>
            </li>

            <li>
                <h3>Security Improvements (Prepared Statements)</h3>
                <p>
                    AI suggested using prepared statements for database inserts to reduce the risk of SQL injection and
                    improve overall security.
                </p>
                <pre><code>
$stmt = $conn->prepare("INSERT INTO contacts (lastname, firstname, email, message) VALUES ('$lastname', '$firstname', '$email', '$message'));
$stmt->bind_param("ssss", $lastname, $firstname, $email, $message);
$stmt->execute();
                </code></pre>
            </li>

            <li>
                <h3> JavaScript Form Toggle</h3>
                <p>
                    AI helped refine the JavaScript used to toggle the "About this form" section, ensuring it was simple,
                    readable, and keyboard-friendly.
                </p>
                <pre><code>
document.getElementById("toggleInfo").addEventListener("click", function() {
    const box = document.getElementById("infoBox");
    box.hidden = !box.hidden;
});
                </code></pre>
            </li>

            <li>
                <h3> Bilingual Text Handling</h3>
                <p>
                    AI assisted in designing the pattern of using <code>$lang</code> and ternary operators to switch text
                    between English and French consistently across pages.
                </p>
                <pre><code>
$lang = $_GET['lang'] ?? 'en';
echo ($lang == 'en') ? 'Contact Us' : 'Contactez-nous';
                </code></pre>
            </li>

            <li>
                <h3> jQuery Validate Configuration</h3>
                <p>
                    AI helped configure the jQuery Validate rules and error classes to match assignment requirements and
                    improve user feedback.
                </p>
                <pre><code>
$("#contactForm").validate({
    errorClass: "myError",
    rules: {
        lastname: { required: true },
        firstname: { required: true },
        email: { required: true, email: true },
        message: { required: true, minlength: 10 }
    }
});
                </code></pre>
            </li>

            <li>
                <h3> Server-Side Validation Structure</h3>
                <p>
                    AI helped structure the PHP validation logic into reusable functions and clear error messages, making
                    the code easier to maintain.
                </p>
                <pre><code>
function validate_email($email) {
    global $email_pattern;
    return preg_match($email_pattern, $email);
}
                </code></pre>
            </li>

            <li>
                <h3> Overall Refactoring and Debugging</h3>
                <p>
                    AI assisted in debugging validation errors, fixing missing <code>alt</code> attributes, and resolving
                    HTML structure issues reported by the W3C validator.
                </p>
            </li>
        </ol>

        <!-- 8. Total Work Summary -->
        <h2>8. Total Work Summary</h2>
        <ul>
            <li>Multi-page bilingual site (Home, Categories, Destinations, Contact, Documentation).</li>
            <li>Full database integration for provinces, categories, destinations, and contact submissions.</li>
            <li>Client-side and server-side validation implemented and tested.</li>
            <li>Accessibility improvements (alt text, labels, keyboard-friendly interactions).</li>
            <li>AI-assisted code segments documented transparently in this section.</li>
        </ul>

        <!-- References Dropdown -->
        <h2>9. Image and Resource References</h2>
        <div class="reference-dropdown">
            <button class="reference-title" onclick="toggleReferences()">References </button>

  <div id="refContent" class="reference-content">
    <div class="reference-item">
        <ol>
      <li><a href="https://travelingcanucks.com/2021/02/landscapes-from-alberta/">Alberta </a>
</li>
      <br><li>
      <a href="https://www.istockphoto.com/photo/beautiful-aerial-view-of-downtown-vancouver-skyline-british-columbia-canada-at-sunset-gm1453719521-489581366?searchscope=image%2Cfilm">British Columbia </a>
</li><br><li>
    <a href="https://stock.adobe.com/ca/search?k=manitoba"> Manitoba</a>
</li><br><li>
    <a href= "https://www.fodors.com/world/north-america/canada/new-brunswick"> New Brunswick</a>
</li><br><li>
    <a href="https://www.tripsavvy.com/newfoundland-and-labrador-1481658"> Newfoundland and Labrador</a>
</li><br><li>
    <a href="https://roadtrippers.com/magazine/prince-edward-island-road-trip/"> Nova Scotia </a>
</li><br><li>
    <a href="https://www.istockphoto.com/search/2/image-film?phrase=ontario+canada+skyline&tracked_gsrp_landing=https%3A%2F%2Fwww.istockphoto.com%2Fphotos%2Fontario-canada-skyline"> Ontario</a>
</li><br><li>
    <a href="https://roadtrippers.com/magazine/prince-edward-island-road-trip/"> Prince Edward</a>
</li><br><li>
    <a href="https://stock.adobe.com/search?k=quebec+city"> Quebec </a>
</li><br> <li>
    <a href="https://www.istockphoto.com/search/2/image-film?phrase=saskatchewan&tracked_gsrp_landing=https%3A%2F%2Fwww.istockphoto.com%2Fphotos%2Fsaskatchewan"> Saskatchewan</a>
</li><br><li>
    <a href="https://www.greeka.com/greece-sightseeing/museums/">Museums </a>
</li> <br><li>
    <a href="https://stock.adobe.com/search?k=park+garden">Parks </a>
</li><br><li>
    <a href="https://ibiene.com/culture/worlds-amazing-old-cultures-preserved-through-photography/">Culture </a>
</li><br> <li>
    <a href="https://www.istockphoto.com/search/2/image-film?phrase=beautiful+beach&tracked_gsrp_landing=https%3A%2F%2Fwww.istockphoto.com%2Fphotos%2Fbeautiful-beach">Beaches </a>
</li><br><li>
    <a href="https://www.timeout.com/travel/best-cities-2026">Cities </a>
</li><br><li>
    <a href="https://www.whipsnadezoo.org/whats-here/habitats/giraffe-heights"> Zoo</a>
</li><br><li>
    <a href="https://www.varscona.com/explore/royal-alberta-museum"> Royal Alberta Museum</a>
</li><br><li>
    <a href="https://thetyee.ca/Culture/2026/04/03/Calgary-Museum-Reinvents-Itself/">Glenbow Museum </a>
</li><br><li>
    <a href="https://goeastofedmonton.com/places/wetaskiwin/reynolds-museum/"> Reynolds-Alberta Museum </a>
</li><br><li>
    <a href="https://www.atlasobscura.com/places/banff-park-museum"> Banff Park Museum </a>
</li><br><li>
    <a href="https://www.facebook.com/thecalgaryzoo/posts/exciting-news-the-wilder-institutecalgary-zoo-was-named-one-of-the-travels-world/10166357562840193/">Calgary Zoo</a></li><br>
<li><a href="https://www.tripadvisor.ca/Attraction_Review-g154914-d556562-Reviews-Valley_Zoo-Edmonton_Alberta.html">Edmonton Valley</a>
</li><br><li>
    <a href="https://www.tripadvisor.ca/Attraction_Review-g681240-d2165384-Reviews-Discovery_Wildlife_Park-Innisfail_Alberta.html">Discovery Park </a>
</li><br><li>
    <a href="https://www.blackhillshikingbikingandmore.com/sylvan-lake">Sylvan Beach</a>
</li><br><li>
    <a href="https://www.albertamamas.com/camping-alberta-wabamun-lake/"> Wabamun Lake Beach</a>
</li><br><li>
    <a href="https://www.tiktok.com/@artcreativeca/video/7432043549631188230"> Cold Lake Beach Alberta</a>
</li><br><li>
    <a href="https://www.facebook.com/fb-answers/lake-newell-beach-alberta-reviews/"> Lake Newell Beach </a>
</li><br><li>
    <a href="https://www.cbc.ca/news/canada/calgary/arts-commons-nenshi-calgary-funding-council-1.5304589"> Arts Commons</a>
</li><br><li>
    <a href="https://edmonton.taproot.news/briefs/2024/04/26/city-could-inherit-citadel-buildings-maintenance-and-renewal-costs"> Citadel Teatre </a>
</li><br><li>
    <a href="https://www.banffcentre.ca/careers"> Banff Centre for Arts</a>
</li><br><li>
    <a href="https://www.gpsmycity.com/attractions/glenbow-museum-50225.html"> Glenbow Cultural Exhibits</a>
</li><br><li>
    <a href="https://www.instagram.com/p/DRAXFI8j9AN/"> Banff National Park </a>
</li><br><li>
    <a href="https://www.greatrail.com/us/destinations/canada/jasper-national-park/?srsltid=AfmBOorFsqX7yksYjnKcBIIbMAPupTtKZF9z67edR_sAowWMrW5t4jRh"> Jasper Park</a>
</li><br><li>
    <a href="https://www.nationalparkstraveler.org/2023/02/elk-island-national-park-seeks-public-input-draft-management-plan"> ELk </a>
</li><br><li>
    <a href="https://national-parks.org/canada/waterton-lakes/">Waterton National Park</a>
</li><br><li>
    <a href="https://www.audleytravel.com/canada/places-to-go/alberta/calgary">Calgary City</a>
</li><br><li>
    <a href="https://www.albertaontheplate.com/explore/red-deer/"> Red Deer City</a>
</li><br><li>
    <a href="https://www.expedia.ca/Lethbridge.dx6139556"> Lethbridge City</a>
</li><br><li>
    <a href="https://canadianimmigrant.ca/settlement/profile-of-edmonton-alberta">Edmonnton City</a>
</li><br><li>
    <a href="https://en.wikipedia.org/wiki/Royal_British_Columbia_Museum"> Royal BC Museum</a>
</li><br><li>
    <a href="https://moa.ubc.ca/homepage_feature/museum-of-anthropology/crd_6041/"> Museum Anth</a>
</li><br><li>
    <a href="https://vancouver.kidsoutandabout.com/content/vancouver-maritime-museum">Vancouver Maritime </a>
</li><br><li>
    <a href="https://montecristomagazine.com/magazine/winter-2010/the-beaty-biodiversity-museum#gsc.tab=0"> Beaty Museum</a>
</li><br><li>
    <a href="https://gvzoo.com/news/the-greater-vancouver-zoo-contributes-to-global-knowledge-of-species">Greater_Van_Zoo</a>
</li><br><li>
    <a href="https://victoriasbestplaces.com/tourist-attractions/victoria-bug-zoo/">Victoria Bug Zoo</a>
</li><br><li>
    <a href="https://www.bcwildlife.org/things-to-do.html"> BC Park</a>
</li><br><li>
    <a href="https://explorenorthblog.com/category/vancouver-island/">North Island</a>
</li><br><li>
    <a href="https://explorenorthblog.com/category/vancouver-island/"> English Bay</a>
</li><br><li>
    <a href="https://www.expedia.ca/Kitsilano-Beach-West-Side.d6072275.Vacation-Attraction"> Kitsilano</a>
</li><br><li>
    <a href="https://www.watersidenw.com/whiterocksouthsurrey/"> White Rock </a>
</li><br><li>
    <a href="https://tourismtofino.com/activity/beaches/"> Long Beach</a>
</li><br><li>
    <a href="https://www.coasthotels.com/coast-coal-harbour-vancouver-hotel-by-apa/local-experiences/vancouver-art-gallery"> Vancouver Art</a>
</li><br><li>
    <a href="https://alexandercollege.ca/blog/granville-island-vancouver/"> Granville Island</a>
</li><br><li>
    <a href="https://girlwhowouldbeking.com/2024/07/08/bard-on-the-beach-hamlet/"> Bard on the Beach</a>
</li><br><li>
    <a href="https://weexplorecanada.com/chinatown-in-vancouver/"> Chinatown</a>
    </li><br><li>
        <a href="https://www.lhermitagevancouver.com/blog/everything-you-need-to-know-about-stanley-park"> Stanley</a>
</li><br><li>
  <a href="https://canadauntamed.com/blogs/untamed/top-10-things-to-do-in-pacific-rim-national-park-reserve?srsltid=AfmBOooKYPqicyr-gNYqDTFGi_AFOK93oBrHWaf9DMMEWnaebekKBdLz"> Pacific </a>
</li><br><li>
    <a href="https://www.redhairtravel.com/en/countries/canada/yoho-national-park/"> YOho</a>
</li><br><li>
    <a href="https://gocampingbc.com/park/garibaldi/">Garibaldi Provincial Park</a>
</li><br><li>
    <a href="https://www.latimes.com/travel/list/best-things-to-do-vancouver-and-vancouver-islandhttps://www.latimes.com/travel/list/best-things-to-do-vancouver-and-vancouver-island"> Vancouver City</a>
</li><br><li>
    <a href="https://www.rwongphoto.com/gallery/victoria-bc-pictures/?srsltid=AfmBOoorXjHjMn6AmmwWCNKTOb2ahwsrEuwjj9OsmwT8czu57V36p84V"> Victoria </a>
</li><br><li>
    <a href="https://www.facebook.com/cityofkelowna/">Kelowna</a>
</li><br><li>
    <a href="https://www.facebook.com/cityofkelowna/">Surrey</a>

</ol>
</div>

<script>
function toggleReferences() {
  const content = document.getElementById("refContent");
  content.style.display = content.style.display === "block" ? "none" : "block";
}
</script>
</div>
</main>

<footer>
    <p>&copy; 2026 Travel Canada Explorer</p>
    <p>
        <?php echo ($lang == 'en') ? 'Last updated on:' : 'Dernière mise à jour:'; ?>
        <script>document.write(document.lastModified)</script>
    </p>
</footer>

</body>
</html>

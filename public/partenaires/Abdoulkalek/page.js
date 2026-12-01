// Page du partenaire Abdoulkalek (script fourni avec le kit), servie par noorwan.com sans script en ligne.
const shareMenu=document.getElementById('shareMenu'), shareToggle=document.getElementById('shareToggle');
shareToggle.addEventListener('click',()=>{const open=shareMenu.classList.toggle('open');shareToggle.setAttribute('aria-expanded',String(open));});
const pageUrl=window.location.href;
const translations={
fr:{
pageTitle:"Abdoulkalek | Rideaux & Stores",navHome:"Accueil",navCollection:"Collections",navContact:"Contact",languageLabel:"Choisir la langue",sliderLabel:"Navigation du slider",servicesLabel:"Les atouts de nos stores",videoFallback:"Votre navigateur ne prend pas en charge la lecture vidéo.",altSand:"Store compartimenté coloris sable",altTaupe:"Store compartimenté coloris taupe",altNavy:"Store compartimenté coloris bleu nuit",altPearl:"Store compartimenté coloris gris perle",prevSlide:"Visuel précédent",nextSlide:"Visuel suivant",copyLink:"Copier le lien",nativeShare:"Partager…",heroButton:"Découvrir nos modèles",quoteButton:"Demander un devis",contactUs:"Nous contacter",whatsappContact:"WhatsApp",
feature1:"Structure compartimentée<br>et reliefs distinctifs",feature2:"Une présence élégante<br>à la fenêtre",feature3:"Plusieurs coloris<br>à découvrir",feature4:"Demande de dimensions<br>et devis personnalisé",
videoEyebrow:"Notre modèle en détail",videoTitle:"Store à structure compartimentée",videoText:"Découvrez le relief géométrique du store, ses compartiments réguliers et ses séparations horizontales et verticales. La vidéo présente le produit réel.",
colorsTitle:"Coloris issus des catalogues",colorsSubtitle:"Échantillons réels photographiés dans les PDF fournis",
swatchBeige:"Beige clair",swatchBrown:"Brun",swatchBlue:"Bleu profond",swatchBordeaux:"Bordeaux",swatchRed:"Rouge framboise",
swatchNote:"Échantillons photographiés à partir des catalogues fournis. Les mises en situation illustrent les teintes ; les références sont à confirmer sur les échantillons physiques.",
showMoreSamples:"Voir les 66 autres échantillons",showFewerSamples:"Réduire la galerie",sand:"Sable",taupe:"Taupe",navy:"Bleu nuit",pearl:"Gris perle",
downloadCard:"Télécharger la carte de visite",saveContact:"Ajouter à mes contacts",moreColorLead:"Pour plus de coloris et d’informations",moreColorSub:"merci de nous contacter.",contactTitle:"Un projet de stores ou rideaux ?",contactText:"Contactez-nous pour choisir votre modèle, vérifier les coloris disponibles et demander un devis personnalisé.",
shareText:"Découvrez Abdoulkalek, Rideaux & Stores.",shareAria:"Partager cette page",menuAria:"Ouvrir le menu",
slides:[
{eyebrow:"Salon · Beige clair · Réf. K-XT-13",title:"Le détail qui transforme votre intérieur",text:"Une teinte beige claire issue du nuancier fourni, pour une ambiance douce et lumineuse."},
{eyebrow:"Bureau · Brun · Réf. K-XT-3",title:"Un cadre de travail à votre image",text:"Une nuance brune chaleureuse, reprise du nuancier de stores fourni."},
{eyebrow:"Bureau · Store bordeaux · Ambiance chaleureuse",title:"Une couleur chaude pour un espace raffiné",text:"Un store compartimenté bordeaux dans une mise en situation de bureau, pour une atmosphère élégante et chaleureuse."}]},
en:{
pageTitle:"Abdoulkalek | Curtains & Blinds",navHome:"Home",navCollection:"Collections",navContact:"Contact",languageLabel:"Choose language",sliderLabel:"Slider navigation",servicesLabel:"Why choose our blinds",videoFallback:"Your browser does not support video playback.",altSand:"Sand compartmented blind",altTaupe:"Taupe compartmented blind",altNavy:"Midnight-blue compartmented blind",altPearl:"Pearl-grey compartmented blind",prevSlide:"Previous slide",nextSlide:"Next slide",copyLink:"Copy link",nativeShare:"Share…",heroButton:"Discover our designs",quoteButton:"Request a quote",contactUs:"Contact us",whatsappContact:"WhatsApp",
feature1:"Compartmented structure<br>and distinctive relief",feature2:"An elegant presence<br>at the window",feature3:"Several colours<br>to discover",feature4:"Custom measurements<br>and personalised quote",
videoEyebrow:"Our design in detail",videoTitle:"Compartmented-structure blind",videoText:"Discover the blind’s geometric relief, regular compartments, and horizontal and vertical divisions. The video shows the actual product.",
colorsTitle:"Colours from the catalogues",colorsSubtitle:"Actual samples photographed from the supplied PDFs",
swatchBeige:"Light beige",swatchBrown:"Brown",swatchBlue:"Deep blue",swatchBordeaux:"Burgundy",swatchRed:"Raspberry red",
swatchNote:"Samples photographed from the supplied catalogues. Room scenes illustrate the shades; confirm references against physical samples.",
showMoreSamples:"View the other 66 samples",showFewerSamples:"Show fewer samples",sand:"Sand",taupe:"Taupe",navy:"Midnight blue",pearl:"Pearl grey",
downloadCard:"Download business card",saveContact:"Add to my contacts",moreColorLead:"For more colours and information",moreColorSub:"please contact us.",contactTitle:"Planning a blind or curtain project?",contactText:"Contact us to choose your design, check available colours, and request a personalised quote.",
shareText:"Discover Abdoulkalek, Curtains & Blinds.",shareAria:"Share this page",menuAria:"Open menu",
slides:[
{eyebrow:"Living room · Light beige · Ref. K-XT-13",title:"The detail that transforms your interior",text:"A light beige shade taken from the supplied colour catalogue, for a soft and bright atmosphere."},
{eyebrow:"Office · Brown · Ref. K-XT-3",title:"A workspace that reflects your style",text:"A warm brown shade taken from the supplied blind catalogue."},
{eyebrow:"Office · Burgundy blind · Warm atmosphere",title:"A warm shade for a refined space",text:"A burgundy compartmented blind shown in an office setting, creating an elegant and welcoming atmosphere."}]},
ar:{
pageTitle:"عبدولكالك | الستائر",navHome:"الرئيسية",navCollection:"المجموعات",navContact:"اتصل بنا",languageLabel:"اختر اللغة",sliderLabel:"التنقل بين الشرائح",servicesLabel:"مميزات الستائر",videoFallback:"متصفحك لا يدعم تشغيل الفيديو.",altSand:"ستارة مقسّمة باللون الرملي",altTaupe:"ستارة مقسّمة بلون تاوب",altNavy:"ستارة مقسّمة باللون الأزرق الليلي",altPearl:"ستارة مقسّمة باللون الرمادي اللؤلؤي",prevSlide:"الشريحة السابقة",nextSlide:"الشريحة التالية",copyLink:"نسخ الرابط",nativeShare:"مشاركة…",heroButton:"اكتشفوا تصاميمنا",quoteButton:"اطلبوا عرض سعر",contactUs:"تواصلوا معنا",whatsappContact:"واتساب",
feature1:"تصميم مقسّم<br>وتفاصيل بارزة مميزة",feature2:"لمسة أنيقة<br>للنافذة",feature3:"ألوان متعددة<br>للاكتشاف",feature4:"تحديد المقاسات<br>وعرض سعر مخصص",
videoEyebrow:"تفاصيل تصميمنا",videoTitle:"ستارة بتصميم مقسّم",videoText:"اكتشفوا التصميم الهندسي للستارة وتقسيماتها المنتظمة وفواصلها الأفقية والعمودية. يعرض الفيديو المنتج الحقيقي.",
colorsTitle:"ألوان من الكتالوجات",colorsSubtitle:"عينات فعلية مصوّرة من ملفات PDF المرفقة",
swatchBeige:"بيج فاتح",swatchBrown:"بني",swatchBlue:"أزرق عميق",swatchBordeaux:"عنابي",swatchRed:"أحمر توتي",
swatchNote:"صور العينات مأخوذة من الكتالوجات المرفقة. صور الغرف توضيحية؛ يرجى تأكيد اللون والمرجع من العينات الفعلية.",
showMoreSamples:"عرض العينات الـ66 الأخرى",showFewerSamples:"عرض عدد أقل",sand:"رملي",taupe:"تاوب",navy:"أزرق ليلي",pearl:"رمادي لؤلؤي",
downloadCard:"تنزيل بطاقة العمل",saveContact:"أضف إلى جهات الاتصال",moreColorLead:"لمعرفة المزيد من الألوان والمعلومات",moreColorSub:"يرجى التواصل معنا.",contactTitle:"هل لديكم مشروع ستائر؟",contactText:"تواصلوا معنا لاختيار التصميم والتحقق من الألوان المتاحة وطلب عرض سعر مخصص.",
shareText:"اكتشفوا عبدولكالك، الستائر وحلول النوافذ.",shareAria:"مشاركة هذه الصفحة",menuAria:"فتح القائمة",
slides:[
{eyebrow:"غرفة المعيشة · بيج فاتح · K-XT-13",title:"تفصيل يغيّر أناقة منزلكم",text:"درجة بيج فاتحة مأخوذة من كتالوج الألوان المرفق، لأجواء هادئة ومشرقة."},
{eyebrow:"مكتب · بني · K-XT-3",title:"مساحة عمل تعكس ذوقكم",text:"درجة بنية دافئة مأخوذة من كتالوج الستائر المرفق."},
{eyebrow:"مكتب · ستارة عنابية · أجواء دافئة",title:"لون دافئ لمساحة أنيقة",text:"ستارة مقسمة باللون العنابي ضمن تصميم مكتب أنيق ودافئ."}]},
so:{
pageTitle:"Abdoulkalek | Daahyada & Daaqadaha",navHome:"Bogga hore",navCollection:"Ururinta",navContact:"Xiriir",languageLabel:"Dooro luqadda",sliderLabel:"U gudub sawirrada",servicesLabel:"Faa'iidooyinka daahyadeenna",videoFallback:"Barowsarkaagu ma taageerayo daawashada fiidyowga.",altSand:"Daah qaybo leh oo midab ciid ah",altTaupe:"Daah qaybo leh oo midab taupe ah",altNavy:"Daah qaybo leh oo buluug madow ah",altPearl:"Daah qaybo leh oo cawl luul ah",prevSlide:"Sawirkii hore",nextSlide:"Sawirka xiga",copyLink:"Nuqul ka samee xiriirka",nativeShare:"La wadaag…",heroButton:"Eeg naqshadahayaga",quoteButton:"Codso qiimeyn",contactUs:"Nala soo xiriir",whatsappContact:"WhatsApp",
feature1:"Qaab qaybo u kala qaybsan<br>iyo muuqaal gaar ah",feature2:"Qurux iyo xarrago<br>daaqadda agteeda",feature3:"Midabbo kala duwan<br>oo la heli karo",feature4:"Cabbirro gaar ah<br>iyo qiimeyn kuu gaar ah",
videoEyebrow:"Faahfaahinta naqshadeenna",videoTitle:"Daah leh qaab qaybo u kala qaybsan",videoText:"Eeg qaabka joomatariyeed ee daaha, qaybihiisa siman iyo kala-qaybintiisa jiifka iyo taagan. Muuqaalku wuxuu tusayaa badeecadda dhabta ah.",
colorsTitle:"Midabbada ku jira buugga",colorsSubtitle:"Muunado dhab ah oo laga sawiray PDF-yada aad bixisay",
swatchBeige:"Beige khafiif ah",swatchBrown:"Bunni",swatchBlue:"Buluug qoto dheer",swatchBordeaux:"Burgundy",swatchRed:"Casaan raspberry",
swatchNote:"Muunadaha waxaa laga sawiray buuggaagta aad bixisay. Sawirrada qolalku waa tusaale; ku xaqiiji midabka muunadda dhabta ah.",
showMoreSamples:"Eeg 66-ka muunadood ee kale",showFewerSamples:"Yaree muunadaha",sand:"Ciid",taupe:"Taupe",navy:"Buluug madow",pearl:"Cawl luul ah",
downloadCard:"Soo dejiso kaarka ganacsiga",saveContact:"Ku dar xiriirrada",moreColorLead:"Midabbo iyo macluumaad dheeraad ah",moreColorSub:"fadlan nala soo xiriir.",contactTitle:"Ma leedahay mashruuc daah ama daah-daaqadeed?",contactText:"Nala soo xiriir si aad u doorato naqshadda, u hubiso midabbada la heli karo, una codsato qiimeyn kuu gaar ah.",
shareText:"Baro Abdoulkalek, Daahyada iyo daboollada daaqadaha.",shareAria:"La wadaag boggan",menuAria:"Fur liiska",
slides:[
{eyebrow:"Qolka fadhiga · Beige khafiif ah · K-XT-13",title:"Faahfaahinta beddesha quruxda gurigaaga",text:"Midab beige khafiif ah oo laga soo qaatay buugga midabbada aad bixisay."},
{eyebrow:"Xafiis · Bunni · K-XT-3",title:"Goob shaqo oo muujinaysa dhadhankaaga",text:"Midab bunni diirran oo laga soo qaatay buugga daahyada aad bixisay."},
{eyebrow:"Xafiis · Daah burgundy · Jawiga diirran",title:"Midab diirran oo meel qurux badan",text:"Daah qaybo leh oo burgundy ah, laguna muujiyey xafiis casri ah."}]},
am:{
pageTitle:"Abdoulkalek | መጋረጃዎች",navHome:"መነሻ",navCollection:"ስብስቦች",navContact:"ያግኙን",languageLabel:"ቋንቋ ይምረጡ",sliderLabel:"የምስል ማሰሻ",servicesLabel:"የመጋረጃዎቻችን ጥቅሞች",videoFallback:"አሳሽዎ ቪዲዮ ማጫወትን አይደግፍም።",altSand:"የአሸዋ ቀለም ያለው ክፍል ያለው መጋረጃ",altTaupe:"ታውፕ ቀለም ያለው መጋረጃ",altNavy:"ጥቁር ሰማያዊ መጋረጃ",altPearl:"ዕንቁ ግራጫ መጋረጃ",prevSlide:"ቀዳሚው ምስል",nextSlide:"ቀጣዩ ምስል",copyLink:"አገናኙን ቅዳ",nativeShare:"አጋራ…",heroButton:"ሞዴሎቻችንን ይመልከቱ",quoteButton:"የዋጋ ጥያቄ ይላኩ",contactUs:"ያግኙን",whatsappContact:"WhatsApp",
feature1:"በክፍል የተዋቀረ ንድፍ<br>እና ልዩ ጌጣጌጥ",feature2:"በመስኮት ላይ<br>የሚያምር ገጽታ",feature3:"የተለያዩ ቀለሞች<br>ለመምረጥ",feature4:"ትክክለኛ መጠኖች<br>እና የግል የዋጋ ጥያቄ",
videoEyebrow:"የምርቱ ዝርዝር",videoTitle:"በክፍል የተዋቀረ መጋረጃ",videoText:"የመጋረጃውን ጂኦሜትሪያዊ ቅርጽ፣ መደበኛ ክፍሎቹን እና አግድምና ቁመታዊ ክፍፍሎቹን ይመልከቱ። ቪዲዮው እውነተኛውን ምርት ያሳያል።",
colorsTitle:"ከካታሎጎቹ የተወሰዱ ቀለሞች",colorsSubtitle:"ከተሰጡት PDF ፋይሎች የተነሱ እውነተኛ ናሙናዎች",
swatchBeige:"ቀላል ቤዥ",swatchBrown:"ቡናማ",swatchBlue:"ጥልቅ ሰማያዊ",swatchBordeaux:"በርገንዲ",swatchRed:"ራስበሪ ቀይ",
swatchNote:"ናሙናዎቹ ከቀረቡት ካታሎጎች የተነሱ ፎቶዎች ናቸው። የክፍል ምስሎቹ ማብራሪያ ናቸው፤ በእውነተኛ ናሙና ያረጋግጡ።",
showMoreSamples:"ሌሎቹን 66 ናሙናዎች ይመልከቱ",showFewerSamples:"ጋለሪውን ይቀንሱ",sand:"አሸዋ",taupe:"ታውፕ",navy:"ጥቁር ሰማያዊ",pearl:"ዕንቁ ግራጫ",
downloadCard:"የንግድ ካርዱን ያውርዱ",saveContact:"ወደ እውቂያዎች ያክሉ",moreColorLead:"ለተጨማሪ ቀለሞችና መረጃዎች",moreColorSub:"እባክዎ ያግኙን።",contactTitle:"የመጋረጃ ፕሮጀክት አለዎት?",contactText:"ሞዴል ለመምረጥ፣ ያሉትን ቀለሞች ለማረጋገጥ እና የግል የዋጋ ጥያቄ ለማቅረብ ያግኙን።",
shareText:"Abdoulkalek፣ መጋረጃዎችን ይመልከቱ።",shareAria:"ይህን ገጽ አጋራ",menuAria:"ምናሌውን ክፈት",
slides:[
{eyebrow:"ሳሎን · ቀላል ቤዥ · K-XT-13",title:"ውስጣዊ አቀማመጥዎን የሚቀይር ዝርዝር",text:"ከቀረበው የቀለም ካታሎግ የተወሰደ ቀላል ቤዥ ቀለም።"},
{eyebrow:"ቢሮ · ቡናማ · K-XT-3",title:"የእርስዎን ስታይል የሚያንጸባርቅ የሥራ ቦታ",text:"ከቀረበው የመጋረጃ ካታሎግ የተወሰደ ሞቅ ያለ ቡናማ ቀለም።"},
{eyebrow:"ቢሮ · በርገንዲ መጋረጃ · ሞቅ ያለ አየር",title:"ለተራቀቀ ቦታ ሞቅ ያለ ቀለም",text:"በቢሮ ውስጥ የታየ በርገንዲ የተከፋፈለ መጋረጃ።"}]}
};
let currentLang='fr', currentSlide=0;
const slideImages=["assets/hero-salon-recul.jpg","assets/hero-bureau-recul.jpg","assets/hero-bordeaux-store-bureau.jpg"];

const catalogToggle=document.getElementById('catalogToggle');
const catalogGallery=document.getElementById('catalogGallery');
if(catalogToggle && catalogGallery){
  catalogToggle.addEventListener('click',()=>{
    const expanded=catalogGallery.classList.toggle('expanded');
    catalogToggle.setAttribute('aria-expanded',String(expanded));
    catalogToggle.textContent=expanded?translations[currentLang].showFewerSamples:translations[currentLang].showMoreSamples;
  });
}

const langSelect=document.getElementById('languageSelect');
const hero=document.querySelector('.hero'), heroTitle=document.getElementById('heroTitle'), heroText=document.getElementById('heroText'), heroEyebrow=document.getElementById('heroEyebrow');
const dots=[...document.querySelectorAll('.dots button')];
function renderSlide(n){
 currentSlide=(n+3)%3;
 const slide=translations[currentLang].slides[currentSlide];
 hero.style.backgroundImage=`url('${slideImages[currentSlide]}')`;
 heroTitle.textContent=slide.title;heroText.textContent=slide.text;heroEyebrow.textContent=slide.eyebrow;
 dots.forEach((d,i)=>d.classList.toggle('active',i===currentSlide));
}
function setLanguage(lang){
 currentLang=translations[lang]?lang:'fr';
 const t=translations[currentLang];
 document.documentElement.lang=currentLang;
 document.documentElement.dir=currentLang==='ar'?'rtl':'ltr';
 document.body.dir=currentLang==='ar'?'rtl':'ltr';
 document.querySelectorAll('[data-i18n]').forEach(el=>{const key=el.getAttribute('data-i18n');if(t[key])el.innerHTML=t[key];});
 document.querySelector('.language-picker').setAttribute('aria-label',t.languageLabel);
 document.getElementById('sliderDots').setAttribute('aria-label',t.sliderLabel);
 document.getElementById('services').setAttribute('aria-label',t.servicesLabel);
 document.getElementById('videoFallback').textContent=t.videoFallback;
 if(catalogToggle){catalogToggle.textContent=catalogGallery.classList.contains('expanded')?t.showFewerSamples:t.showMoreSamples;}

 document.getElementById('shareToggle').title=t.shareAria;
 document.getElementById('prevSlide').setAttribute('aria-label',t.prevSlide);
 document.getElementById('nextSlide').setAttribute('aria-label',t.nextSlide);
 document.querySelector('meta[name="description"]').content=t.shareText;
 document.getElementById('videoEyebrow').textContent=t.videoEyebrow;
 document.getElementById('videoTitle').textContent=t.videoTitle;
 document.getElementById('videoText').textContent=t.videoText;
 document.getElementById('colorsTitle').textContent=t.colorsTitle;
 document.getElementById('colorsSubtitle').textContent=t.colorsSubtitle;
 document.getElementById('moreColorLead').textContent=t.moreColorLead;
 document.getElementById('moreColorSub').textContent=t.moreColorSub;
 document.getElementById('contactTitle').textContent=t.contactTitle;
 document.getElementById('contactText').textContent=t.contactText;
 shareToggle.setAttribute('aria-label',t.shareAria);
 document.getElementById('mobileMenuButton').setAttribute('aria-label',t.menuAria);
 document.getElementById('copyLink').textContent=t.copyLink;
 document.title=t.pageTitle;
 renderSlide(currentSlide);
}
langSelect.addEventListener('change',()=>setLanguage(langSelect.value));
setLanguage('fr');

const getShareText=()=>translations[currentLang].shareText;
function refreshShareLinks(){
 const text=getShareText();
 document.getElementById('shareWhatsApp').href='https://wa.me/?text='+encodeURIComponent(text+' '+pageUrl);
 document.getElementById('shareFacebook').href='https://www.facebook.com/sharer/sharer.php?u='+encodeURIComponent(pageUrl);
 document.getElementById('shareTelegram').href='https://t.me/share/url?url='+encodeURIComponent(pageUrl)+'&text='+encodeURIComponent(text);
}
refreshShareLinks();
langSelect.addEventListener('change',refreshShareLinks);
document.getElementById('copyLink').addEventListener('click',async()=>{
 try{await navigator.clipboard.writeText(pageUrl);document.getElementById('copyLink').textContent=currentLang==='fr'?'Lien copié ✓':currentLang==='en'?'Link copied ✓':currentLang==='ar'?'تم نسخ الرابط ✓':currentLang==='so'?'Xiriirka waa la koobiyey ✓':'አገናኙ ተቀድቷል ✓';}
 catch(e){prompt(translations[currentLang].copyLink,pageUrl);}
});
document.getElementById('nativeShare').addEventListener('click',async()=>{
 if(navigator.share){try{await navigator.share({title:'Abdoulkalek | Rideaux & Stores',text:getShareText(),url:pageUrl});}catch(e){}}
 else{document.getElementById('copyLink').click();}
});
document.getElementById('prevSlide').addEventListener('click',()=>renderSlide(currentSlide-1));
document.getElementById('nextSlide').addEventListener('click',()=>renderSlide(currentSlide+1));
dots.forEach((d,i)=>d.addEventListener('click',()=>renderSlide(i)));
let slideTimer=setInterval(()=>renderSlide(currentSlide+1),6500);
hero.addEventListener('mouseenter',()=>clearInterval(slideTimer));
hero.addEventListener('mouseleave',()=>{clearInterval(slideTimer);slideTimer=setInterval(()=>renderSlide(currentSlide+1),6500);});

// Bouton du menu au téléphone (ancien onclick en ligne, déplacé ici pour la politique de sécurité du contenu).
const mobileMenuButton=document.getElementById('mobileMenuButton'), mobileNav=document.getElementById('nav');
mobileMenuButton.addEventListener('click',()=>{const open=mobileNav.classList.toggle('open');mobileMenuButton.setAttribute('aria-expanded',String(open));});

<?php
// campuses.php
// Elite Scholar — Campuses Page

$primaryColor = '#102E50';
$accentColor  = '#FFD700';

// ----- 24 sample campuses -----
$campuses = [
    [
        "name" => "Elite Scholar Main Campus",
        "city" => "Karachi",
        "image" => "https://images.unsplash.com/photo-1682956767575-79aac8acb17c?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8c2Nob29sJTIwZ2F0ZXxlbnwwfHwwfHx8MA%3D%3D",
        "address" => "City Center, Karachi",
        "map_link" => "https://maps.google.com/?q=City+Center+Karachi",
        "lat" => 24.8607, "lng" => 67.0011,
        "hours_weekdays" => "8:00 AM - 5:00 PM",
        "hours_weekends" => "Closed",
        "days" => "Monday - Friday",
        "control" => "Board of Elite Scholar",
        "phone" => "+92-300-1234567",
        "email" => "main@elitescholar.edu.pk",
        "whatsapp" => "+923001234567",
        "facilities" => ["Library","Science Lab","Computer Lab","Playground","Auditorium"],
        "programs" => "Primary, Middle, Matric, O/A Levels",
        "achievements" => "Winner — National Science Fair 2024",
        "gallery" => [
            "https://source.unsplash.com/400x300/?school,lab",
            "https://source.unsplash.com/400x300/?school,playground",
            "https://source.unsplash.com/400x300/?school,auditorium"
        ]
    ],
    [
        "name" => "Elite Scholar North Campus",
        "city" => "Karachi",
        "image" => "https://media.istockphoto.com/id/1456749194/photo/college-students-arriving-for-night-school.webp?a=1&b=1&s=612x612&w=0&k=20&c=ptmhOcZ0QKhQWUvO36CY8Q2U1km4BMIQs7O4phD-BfQ=",
        "address" => "North Nazimabad, Karachi",
        "map_link" => "https://maps.google.com/?q=North+Nazimabad+Karachi",
        "lat" => 24.9292, "lng" => 67.0369,
        "hours_weekdays" => "9:00 AM - 4:00 PM",
        "hours_weekends" => "Saturday: 9:00 AM - 1:00 PM",
        "days" => "Monday - Saturday",
        "control" => "Principal Mr. Jawwad",
        "phone" => "+92-311-9876543",
        "email" => "north@elitescholar.edu.pk",
        "whatsapp" => "+923119876543",
        "facilities" => ["Library","Science Lab","Playground"],
        "programs" => "Primary, Middle",
        "achievements" => "Best Sports Campus 2023",
        "gallery" => [
            "https://source.unsplash.com/400x300/?library,school",
            "https://source.unsplash.com/400x300/?science,lab"
        ]
    ],
    // 22 more campuses (sample across major cities). You can edit names, addresses, coords as needed.
    [
        "name"=>"Elite Scholar South Campus","city"=>"Karachi",
        "image"=>"https://media.istockphoto.com/id/1317007945/photo/exterior-view-of-a-typical-american-school-building.jpg?s=612x612&w=0&k=20&c=FffTSUEMo9VODNLVR6AL7KEEgdMIucu5wgixzTMiBgk=",
        "address"=>"DHA Phase 6, Karachi",
        "map_link"=>"https://maps.google.com/?q=DHA+Phase+6+Karachi",
        "lat"=>24.8170,"lng"=>67.0061,
        "hours_weekdays"=>"7:30 AM - 2:00 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Principal Miss Ummehani",
        "phone"=>"+92-321-5554444","email"=>"south@elitescholar.edu.pk","whatsapp"=>"+923215554444",
        "facilities"=>["Computer Lab","Auditorium","Playground"],
        "programs"=>"Primary, Middle, Matric","achievements"=>"Outstanding Community Service 2022",
        "gallery"=>["https://source.unsplash.com/400x300/?playground,school","https://source.unsplash.com/400x300/?students,school"]
    ],
    [
        "name"=>"Elite Scholar East Campus","city"=>"Lahore",
        "image"=>"https://media.istockphoto.com/id/167443060/photo/entrance-for-a-modern-school.jpg?s=612x612&w=0&k=20&c=ROe6qubBci1CcwIT92CdOjd-C7ECE_beu4Q1ZOVeQsU=",
        "address"=>"Model Town, Lahore","map_link"=>"https://maps.google.com/?q=Model+Town+Lahore",
        "lat"=>31.5204,"lng"=>74.3587,
        "hours_weekdays"=>"8:00 AM - 4:30 PM","hours_weekends"=>"Saturday: 9:00 AM - 12:00 PM",
        "days"=>"Monday - Saturday","control"=>"Principal Ms. Ayesha",
        "phone"=>"+92-42-1234567","email"=>"east@elitescholar.edu.pk","whatsapp"=>"+92421234567",
        "facilities"=>["Library","Computer Lab","Science Lab"],
        "programs"=>"Primary, Middle, Matric, O/A Levels","achievements"=>"Top Academic Performance 2023",
        "gallery"=>["https://source.unsplash.com/400x300/?students,classroom","https://source.unsplash.com/400x300/?school,building"]
    ],
    [
        "name"=>"Elite Scholar West Campus","city"=>"Lahore",
        "image"=>"https://media.istockphoto.com/id/94732796/photo/a-deserted-modern-school-building-during-day-time.jpg?s=612x612&w=0&k=20&c=yn93k-rzf6T8NuZUPOLieXWxsJC7w4xrXhu_bwNcPMg=",
        "address"=>"Johar Town, Lahore","map_link"=>"https://maps.google.com/?q=Johar+Town+Lahore",
        "lat"=>31.4350,"lng"=>74.2556,
        "hours_weekdays"=>"8:30 AM - 5:00 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Mr. Shah",
        "phone"=>"+92-42-7654321","email"=>"west@elitescholar.edu.pk","whatsapp"=>"+92427654321",
        "facilities"=>["Playground","Auditorium","Library"],
        "programs"=>"Primary, Middle","achievements"=>"Inter-school Debate Winners 2024",
        "gallery"=>["https://source.unsplash.com/400x300/?auditorium,school","https://source.unsplash.com/400x300/?debate,school"]
    ],
    [
        "name"=>"Elite Scholar Central Campus","city"=>"Islamabad",
        "image"=>"https://source.unsplash.com/800x450/?school,islamabad,building",
        "address"=>"F-6 Markaz, Islamabad","map_link"=>"https://maps.google.com/?q=F-6+Markaz+Islamabad",
        "lat"=>33.6956,"lng"=>73.0542,
        "hours_weekdays"=>"8:00 AM - 4:00 PM","hours_weekends"=>"Saturday: 9:00 AM - 12:00 PM",
        "days"=>"Monday - Saturday","control"=>"Principal Dr. Khan",
        "phone"=>"+92-51-5551122","email"=>"central@elitescholar.edu.pk","whatsapp"=>"+92515551122",
        "facilities"=>["Science Lab","Computer Lab","Library","Playground"],
        "programs"=>"Primary, Middle, Matric, O/A Levels","achievements"=>"Science Olympiad Finalists 2022",
        "gallery"=>["https://source.unsplash.com/400x300/?science,lab","https://source.unsplash.com/400x300/?computer,lab"]
    ],
    [
        "name"=>"Elite Scholar Hills Campus","city"=>"Murree",
        "image"=>"https://source.unsplash.com/800x450/?school,hills,building",
        "address"=>"Mall Road, Murree","map_link"=>"https://maps.google.com/?q=Mall+Road+Murree",
        "lat"=>33.9069,"lng"=>73.3886,
        "hours_weekdays"=>"8:30 AM - 3:30 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Ms. Sana",
        "phone"=>"+92-51-9998877","email"=>"hills@elitescholar.edu.pk","whatsapp"=>"+92519998877",
        "facilities"=>["Playground","Outdoor Sports","Library"],
        "programs"=>"Primary","achievements"=>"Eco Club Award 2021",
        "gallery"=>["https://source.unsplash.com/400x300/?mountain,school","https://source.unsplash.com/400x300/?outdoors,school"]
    ],
    [
        "name"=>"Elite Scholar City Campus","city"=>"Peshawar",
        "image"=>"https://source.unsplash.com/800x450/?school,peshawar,building",
        "address"=>"University Road, Peshawar","map_link"=>"https://maps.google.com/?q=University+Road+Peshawar",
        "lat"=>34.0151,"lng"=>71.5249,
        "hours_weekdays"=>"9:00 AM - 5:00 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Mr. Ali",
        "phone"=>"+92-91-1239876","email"=>"city@elitescholar.edu.pk","whatsapp"=>"+92911239876",
        "facilities"=>["Science Lab","Library","Computer Lab"],
        "programs"=>"Primary, Middle, Matric","achievements"=>"Regional Science Fair 2020",
        "gallery"=>["https://source.unsplash.com/400x300/?school,peshawar","https://source.unsplash.com/400x300/?students,group"]
    ],
    [
        "name"=>"Elite Scholar Valley Campus","city"=>"Abbottabad",
        "image"=>"https://source.unsplash.com/800x450/?school,valley,building",
        "address"=>"Kakul Road, Abbottabad","map_link"=>"https://maps.google.com/?q=Kakul+Road+Abbottabad",
        "lat"=>34.1688,"lng"=>73.2215,
        "hours_weekdays"=>"8:00 AM - 4:00 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Ms. Noor",
        "phone"=>"+92-995-112233","email"=>"valley@elitescholar.edu.pk","whatsapp"=>"+92995112233",
        "facilities"=>["Library","Playground","Computer Lab"],
        "programs"=>"Primary, Middle","achievements"=>"Best Cultural Program 2019",
        "gallery"=>["https://source.unsplash.com/400x300/?school,outdoor","https://source.unsplash.com/400x300/?cultural,school"]
    ],
    [
        "name"=>"Elite Scholar River Campus","city"=>"Multan",
        "image"=>"https://source.unsplash.com/800x450/?school,multan,building",
        "address"=>"Cantt Area, Multan","map_link"=>"https://maps.google.com/?q=Cantt+Area+Multan",
        "lat"=>30.1575,"lng"=>71.5249,
        "hours_weekdays"=>"8:30 AM - 4:30 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Mr. Faraz",
        "phone"=>"+92-61-3456789","email"=>"river@elitescholar.edu.pk","whatsapp"=>"+92613456789",
        "facilities"=>["Auditorium","Science Lab","Library"],
        "programs"=>"Primary, Middle, Matric","achievements"=>"Drama Trophy 2022",
        "gallery"=>["https://source.unsplash.com/400x300/?auditorium,school","https://source.unsplash.com/400x300/?drama,school"]
    ],
    [
        "name"=>"Elite Scholar Garden Campus","city"=>"Faisalabad",
        "image"=>"https://source.unsplash.com/800x450/?school,garden,building",
        "address"=>"Madina Town, Faisalabad","map_link"=>"https://maps.google.com/?q=Madina+Town+Faisalabad",
        "lat"=>31.4180,"lng"=>73.0770,
        "hours_weekdays"=>"8:00 AM - 4:00 PM","hours_weekends"=>"Saturday: 9:00 AM - 12:00 PM",
        "days"=>"Monday - Saturday","control"=>"Ms. Irum",
        "phone"=>"+92-41-2233445","email"=>"garden@elitescholar.edu.pk","whatsapp"=>"+92412233445",
        "facilities"=>["Playground","Library","Computer Lab"],
        "programs"=>"Primary, Middle","achievements"=>"Inter-school Sports 2023",
        "gallery"=>["https://source.unsplash.com/400x300/?sports,school","https://source.unsplash.com/400x300/?garden,school"]
    ],
    [
        "name"=>"Elite Scholar Coastal Campus","city"=>"Gwadar",
        "image"=>"https://source.unsplash.com/800x450/?coast,school,building",
        "address"=>"Gwadar Port Road, Gwadar","map_link"=>"https://maps.google.com/?q=Gwadar+Port+Gwadar",
        "lat"=>25.1266,"lng"=>62.3254,
        "hours_weekdays"=>"8:00 AM - 2:00 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Mr. Naveed",
        "phone"=>"+92-852-112233","email"=>"coastal@elitescholar.edu.pk","whatsapp"=>"+92852112233",
        "facilities"=>["Playground","Outdoor Learning","Library"],
        "programs"=>"Primary","achievements"=>"Marine Awareness Program 2021",
        "gallery"=>["https://source.unsplash.com/400x300/?coast,school","https://source.unsplash.com/400x300/?marine,school"]
    ],
    [
        "name"=>"Elite Scholar Lakeside Campus","city"=>"Sialkot",
        "image"=>"https://source.unsplash.com/800x450/?school,lakeside,building",
        "address"=>"Sialkot Cantt, Sialkot","map_link"=>"https://maps.google.com/?q=Sialkot+Cantt",
        "lat"=>32.4945,"lng"=>74.5229,
        "hours_weekdays"=>"8:00 AM - 5:00 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Ms. Rabia",
        "phone"=>"+92-52-3344556","email"=>"lakeside@elitescholar.edu.pk","whatsapp"=>"+92523344556",
        "facilities"=>["Computer Lab","Science Lab","Library"],
        "programs"=>"Primary, Middle, Matric","achievements"=>"Robotics Fair 2023",
        "gallery"=>["https://source.unsplash.com/400x300/?robotics,school","https://source.unsplash.com/400x300/?lab,school"]
    ],
    [
        "name"=>"Elite Scholar Heritage Campus","city"=>"Quetta",
        "image"=>"https://source.unsplash.com/800x450/?heritage,school,building",
        "address"=>"Jinnah Road, Quetta","map_link"=>"https://maps.google.com/?q=Jinnah+Road+Quetta",
        "lat"=>30.1798,"lng"=>66.9750,
        "hours_weekdays"=>"9:00 AM - 4:00 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Mr. Rehman",
        "phone"=>"+92-81-2233111","email"=>"heritage@elitescholar.edu.pk","whatsapp"=>"+92812233111",
        "facilities"=>["Library","Cultural Club","Playground"],
        "programs"=>"Primary, Middle","achievements"=>"Cultural Fest 2022",
        "gallery"=>["https://source.unsplash.com/400x300/?culture,school","https://source.unsplash.com/400x300/?festival,school"]
    ],
    [
        "name"=>"Elite Scholar Science Campus","city"=>"Sukkur",
        "image"=>"https://source.unsplash.com/800x450/?science,school,building",
        "address"=>"Civil Lines, Sukkur","map_link"=>"https://maps.google.com/?q=Civil+Lines+Sukkur",
        "lat"=>27.7052,"lng"=>68.8575,
        "hours_weekdays"=>"8:00 AM - 4:30 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Dr. Aslam",
        "phone"=>"+92-71-3456677","email"=>"science@elitescholar.edu.pk","whatsapp"=>"+92713456677",
        "facilities"=>["Science Lab","Research Center","Library"],
        "programs"=>"Middle, Matric, O/A Levels","achievements"=>"Young Scientists Award 2024",
        "gallery"=>["https://source.unsplash.com/400x300/?science,experiments","https://source.unsplash.com/400x300/?research,lab"]
    ],
    [
        "name"=>"Elite Scholar Tech Campus","city"=>"Gujranwala",
        "image"=>"https://source.unsplash.com/800x450/?technology,school,building",
        "address"=>"Model Town, Gujranwala","map_link"=>"https://maps.google.com/?q=Model+Town+Gujranwala",
        "lat"=>32.1877,"lng"=>74.1945,
        "hours_weekdays"=>"8:30 AM - 5:00 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Ms. Hina",
        "phone"=>"+92-55-6677889","email"=>"tech@elitescholar.edu.pk","whatsapp"=>"+92556677889",
        "facilities"=>["Computer Lab","Robotics Lab","Library"],
        "programs"=>"Primary, Middle, Tech Courses","achievements"=>"Coding Marathon Winners 2023",
        "gallery"=>["https://source.unsplash.com/400x300/?coding,school","https://source.unsplash.com/400x300/?robotics,class"]
    ],
    [
        "name"=>"Elite Scholar Arts Campus","city"=>"Hyderabad",
        "image"=>"https://source.unsplash.com/800x450/?arts,school,building",
        "address"=>"Latifabad, Hyderabad","map_link"=>"https://maps.google.com/?q=Latifabad+Hyderabad",
        "lat"=>25.3960,"lng"=>68.3578,
        "hours_weekdays"=>"9:00 AM - 3:30 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Ms. Parveen",
        "phone"=>"+92-22-3344556","email"=>"arts@elitescholar.edu.pk","whatsapp"=>"+92223344556",
        "facilities"=>["Art Studio","Auditorium","Library"],
        "programs"=>"Primary, Middle, Arts","achievements"=>"National Arts Award 2022",
        "gallery"=>["https://source.unsplash.com/400x300/?art,studio","https://source.unsplash.com/400x300/?painting,class"]
    ],
    [
        "name"=>"Elite Scholar Montessori Campus","city"=>"Karachi",
        "image"=>"https://source.unsplash.com/800x450/?montessori,school,children",
        "address"=>"Clifton, Karachi","map_link"=>"https://maps.google.com/?q=Clifton+Karachi",
        "lat"=>24.8093,"lng"=>67.0270,
        "hours_weekdays"=>"9:00 AM - 1:30 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Ms. Fatima",
        "phone"=>"+92-300-9988776","email"=>"montessori@elitescholar.edu.pk","whatsapp"=>"+923009988776",
        "facilities"=>["Play Area","Early Learning Center","Library"],
        "programs"=>"Early Years (Pre-Primary)","achievements"=>"Early Learning Excellence 2021",
        "gallery"=>["https://source.unsplash.com/400x300/?kids,play","https://source.unsplash.com/400x300/?montessori"]
    ],
    [
        "name"=>"Elite Scholar Vocational Campus","city"=>"Lahore",
        "image"=>"https://source.unsplash.com/800x450/?vocational,school,training",
        "address"=>"Industrial Area, Lahore","map_link"=>"https://maps.google.com/?q=Industrial+Area+Lahore",
        "lat"=>31.4620,"lng"=>74.2536,
        "hours_weekdays"=>"8:00 AM - 5:00 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Mr. Saeed",
        "phone"=>"+92-42-7788990","email"=>"vocational@elitescholar.edu.pk","whatsapp"=>"+92427788990",
        "facilities"=>["Workshops","Computer Lab","Library"],
        "programs"=>"Vocational Training, Middle","achievements"=>"Skill Development Award 2023",
        "gallery"=>["https://source.unsplash.com/400x300/?workshop,students","https://source.unsplash.com/400x300/?vocational"]
    ],
    [
        "name"=>"Elite Scholar Sports Campus","city"=>"Karachi",
        "image"=>"https://source.unsplash.com/800x450/?sports,school,ground",
        "address"=>"Sports Complex, Karachi","map_link"=>"https://maps.google.com/?q=Sports+Complex+Karachi",
        "lat"=>24.8615,"lng"=>67.0099,
        "hours_weekdays"=>"7:00 AM - 7:00 PM","hours_weekends"=>"8:00 AM - 5:00 PM",
        "days"=>"Monday - Sunday","control"=>"Coach Bilal",
        "phone"=>"+92-300-4445556","email"=>"sports@elitescholar.edu.pk","whatsapp"=>"+923004445556",
        "facilities"=>["Playground","Indoor Gym","Coach Team"],
        "programs"=>"Sports Academy, Primary, Middle","achievements"=>"Inter-school Champions 2024",
        "gallery"=>["https://source.unsplash.com/400x300/?sports,students","https://source.unsplash.com/400x300/?stadium,school"]
    ],
    [
        "name"=>"Elite Scholar STEM Campus","city"=>"Islamabad",
        "image"=>"https://source.unsplash.com/800x450/?stem,school,science",
        "address"=>"Blue Area, Islamabad","map_link"=>"https://maps.google.com/?q=Blue+Area+Islamabad",
        "lat"=>33.6998,"lng"=>73.0669,
        "hours_weekdays"=>"8:00 AM - 4:30 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Dr. Naila",
        "phone"=>"+92-51-7778899","email"=>"stem@elitescholar.edu.pk","whatsapp"=>"+92517778899",
        "facilities"=>["Robotics Lab","Research Lab","Computer Lab"],
        "programs"=>"Middle, Matric, STEM Courses","achievements"=>"Robotics National Winners 2024",
        "gallery"=>["https://source.unsplash.com/400x300/?robotics,students","https://source.unsplash.com/400x300/?lab"]
    ],
    [
        "name"=>"Elite Scholar Language Campus","city"=>"Rawalpindi",
        "image"=>"https://source.unsplash.com/800x450/?language,school,students",
        "address"=>"Satellite Town, Rawalpindi","map_link"=>"https://maps.google.com/?q=Satellite+Town+Rawalpindi",
        "lat"=>33.5892,"lng"=>73.0441,
        "hours_weekdays"=>"9:00 AM - 3:30 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Ms. Zara",
        "phone"=>"+92-51-3332211","email"=>"language@elitescholar.edu.pk","whatsapp"=>"+92513332211",
        "facilities"=>["Language Lab","Library","Auditorium"],
        "programs"=>"Primary, Middle, Language Courses","achievements"=>"Language Olympiad 2022",
        "gallery"=>["https://source.unsplash.com/400x300/?language,students","https://source.unsplash.com/400x300/?library"]
    ],
    [
        "name"=>"Elite Scholar Green Campus","city"=>"Lahore",
        "image"=>"https://source.unsplash.com/800x450/?green,school,garden",
        "address"=>"Barki Road, Lahore","map_link"=>"https://maps.google.com/?q=Barki+Road+Lahore",
        "lat"=>31.5589,"lng"=>74.2395,
        "hours_weekdays"=>"8:00 AM - 4:00 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Ms. Maria",
        "phone"=>"+92-42-1112233","email"=>"green@elitescholar.edu.pk","whatsapp"=>"+92421112233",
        "facilities"=>["Garden","Eco Club","Library"],
        "programs"=>"Primary, Middle","achievements"=>"Green School Award 2023",
        "gallery"=>["https://source.unsplash.com/400x300/?garden,school","https://source.unsplash.com/400x300/?eco,school"]
    ],
    [
        "name"=>"Elite Scholar Business Campus","city"=>"Karachi",
        "image"=>"https://source.unsplash.com/800x450/?business,school,students",
        "address"=>"PECHS, Karachi","map_link"=>"https://maps.google.com/?q=PECHS+Karachi",
        "lat"=>24.9060,"lng"=>67.0805,
        "hours_weekdays"=>"8:30 AM - 5:00 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Mr. Salman",
        "phone"=>"+92-300-7788990","email"=>"business@elitescholar.edu.pk","whatsapp"=>"+923007788990",
        "facilities"=>["Commerce Lab","Library","Auditorium"],
        "programs"=>"Middle, Matric, Commerce Courses","achievements"=>"Young Entrepreneurs Award 2023",
        "gallery"=>["https://source.unsplash.com/400x300/?business,students","https://source.unsplash.com/400x300/?commerce"]
    ],
    [
        "name"=>"Elite Scholar Research Campus","city"=>"Lahore",
        "image"=>"https://source.unsplash.com/800x450/?research,school,lab",
        "address"=>"University Road, Lahore","map_link"=>"https://maps.google.com/?q=University+Road+Lahore",
        "lat"=>31.5204,"lng"=>74.3587,
        "hours_weekdays"=>"8:00 AM - 6:00 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Dr. Qasim",
        "phone"=>"+92-42-9988776","email"=>"research@elitescholar.edu.pk","whatsapp"=>"+92429988776",
        "facilities"=>["Research Labs","Science Lab","Library"],
        "programs"=>"Matric, O/A Levels, Research Programs","achievements"=>"Research Grants 2024",
        "gallery"=>["https://source.unsplash.com/400x300/?research,lab","https://source.unsplash.com/400x300/?experiment"]
    ],
    [
        "name"=>"Elite Scholar Junior Campus","city"=>"Islamabad",
        "image"=>"https://source.unsplash.com/800x450/?junior,school,children",
        "address"=>"E-11 Sector, Islamabad","map_link"=>"https://maps.google.com/?q=E-11+Islamabad",
        "lat"=>33.6844,"lng"=>73.0479,
        "hours_weekdays"=>"9:00 AM - 2:00 PM","hours_weekends"=>"Closed",
        "days"=>"Monday - Friday","control"=>"Ms. Huma",
        "phone"=>"+92-51-2223344","email"=>"junior@elitescholar.edu.pk","whatsapp"=>"+92512223344",
        "facilities"=>["Play Area","Early Learning","Library"],
        "programs"=>"Pre-Primary, Primary","achievements"=>"Early Learning Award 2020",
        "gallery"=>["https://source.unsplash.com/400x300/?children,school","https://source.unsplash.com/400x300/?play,school"]
    ],
    [
        "name"=>"Elite Scholar Evening Campus","city"=>"Karachi",
        "image"=>"https://source.unsplash.com/800x450/?evening,school,building",
        "address"=>"Korangi, Karachi","map_link"=>"https://maps.google.com/?q=Korangi+Karachi",
        "lat"=>24.8610,"lng"=>67.0750,
        "hours_weekdays"=>"4:00 PM - 9:00 PM","hours_weekends"=>"4:00 PM - 8:00 PM",
        "days"=>"Monday - Sunday","control"=>"Mr. Asad",
        "phone"=>"+92-300-2233445","email"=>"evening@elitescholar.edu.pk","whatsapp"=>"+923002233445",
        "facilities"=>["Adult Classes","Library","Computer Lab"],
        "programs"=>"Evening Classes, Adult Education","achievements"=>"Community Education Initiative",
        "gallery"=>["https://source.unsplash.com/400x300/?evening,school","https://source.unsplash.com/400x300/?adult,education"]
    ],
    
];

// end of data array
$cities = array_values(array_unique(array_column($campuses, 'city')));
sort($cities);

$pageTitle = "Our Campuses — Elite Scholar";
$extraHead = <<<HTML
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <style>
    :root{
      --es-primary: {$primaryColor};
      --es-accent: {$accentColor};
      --es-bg: #ffffff;
      --es-card-radius: 14px;
      --es-transition: 0.35s;
    }
    .es-campus-card {
      perspective: 1200px;
      border: none;
      background: transparent;
      height: 100%;
    }
    .es-campus-inner {
      position: relative;
      width: 100%;
      min-height: 360px;
      border-radius: var(--es-card-radius);
      transform-style: preserve-3d;
      transition: transform var(--es-transition) ease;
    }
    .es-campus-front, .es-campus-back {
      position: absolute;
      left: 0; top: 0;
      width: 100%; height: 100%;
      backface-visibility: hidden;
      border-radius: var(--es-card-radius);
      overflow: hidden;
      transition: box-shadow .25s;
    }
    .es-campus-front {
      transform: rotateY(0deg);
      z-index: 2;
      background: #fff;
      border: 1px solid rgba(16,46,80,0.1);
      box-shadow: 0 6px 16px rgba(16,46,80,0.08);
    }
    .es-campus-front .es-card-img {
      width: 100%;
      height: 190px;
      object-fit: cover;
      display: block;
      transition: transform var(--es-transition);
    }
    .es-campus-card:hover .es-card-img { transform: scale(1.05); }
    .es-campus-front .es-card-body { padding: 14px 16px; }
    .es-campus-title { color: var(--es-primary); font-weight: 700; font-size: 1.05rem; }
    .es-campus-sub { color: #666; font-size: 0.92rem; margin-top: 6px; }
    .es-campus-back {
      transform: rotateY(180deg);
      background: linear-gradient(180deg, var(--es-primary), #145a92);
      color: #fff;
      padding: 16px;
      box-shadow: inset 0 -6px 30px rgba(0,0,0,0.08);
    }
    .es-campus-back p { margin: 6px 0; font-size: 0.9rem; color: rgba(255,255,255,0.95); }
    .es-campus-card:hover .es-campus-inner { transform: rotateY(180deg); }
    .es-contact a { text-decoration: none; color: inherit; }
    #es-map { height: 420px; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(16,46,80,0.1); }
    .es-cta-wrap { background: linear-gradient(90deg, rgba(16,46,80,0.06), rgba(20,90,146,0.04)); padding: 30px; border-radius: 12px; text-align: center; margin-top: 28px; }
    @media (max-width:767px){
      .es-campus-inner { min-height: 410px; }
      .es-campus-front .es-card-img { height: 210px; }
      .es-campus-card:hover .es-campus-inner { transform: none; }
    }
    .es-animated { opacity: 0; transform: translateY(18px); transition: opacity .6s ease, transform .6s ease; }
    .es-animated.es-visible { opacity: 1; transform: none; }
    .leaflet-container .es-pin { pointer-events: none; }
  </style>
HTML;

include __DIR__ . '/nav.php';
?>

<!-- HERO -->
<section class="page-hero">
  <div class="container">
    <h1>Explore Elite Scholar Campuses</h1>
    <p class="mb-4">
      Shaping futures across multiple locations — find the campus nearest to you and discover facilities, programs, and contact details.
    </p>
    <a href="#campuses-grid" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
      <i class="bi bi-building me-1"></i> Browse <?= count($campuses) ?> Campuses
    </a>
  </div>
</section>

<!-- INTRO -->
<section class="py-4">
  <div class="container">
    <div class="bg-light rounded-4 p-4 shadow-sm text-center mb-4">
      <p class="mb-0 text-secondary" style="font-size:1.05rem; line-height:1.7;">
        Elite Scholar operates a network of campuses across Pakistan, each tailored to deliver high-quality education with modern facilities and skilled staff. Filter by city or explore our interactive campus map below.
      </p>
    </div>

    <!-- FILTER BAR -->
    <div class="row g-3 align-items-center mb-4 p-3 bg-white border rounded-3 shadow-sm">
      <div class="col-md-5">
        <label for="cityFilter" class="form-label fw-semibold mb-1">Filter by City</label>
        <select id="cityFilter" class="form-select">
          <option value="all">All Cities (<?= count($campuses) ?> Campuses)</option>
          <?php foreach ($cities as $city): ?>
            <option value="<?= htmlspecialchars(strtolower($city)) ?>"><?= htmlspecialchars($city) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-5">
        <label for="campusSearch" class="form-label fw-semibold mb-1">Search Campus or Program</label>
        <input type="text" id="campusSearch" class="form-control" placeholder="Search by name, area, or STEM/O-Levels...">
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="button" id="resetCampusFilter" class="btn btn-outline-secondary w-100 mt-md-4">Reset</button>
      </div>
    </div>

    <!-- CAMPUS GRID -->
    <div id="campuses-grid" class="row g-4">
      <?php foreach($campuses as $i => $c): 
        $wa = preg_replace('/\D+/', '', $c['whatsapp']);
        $searchBlob = strtolower($c['name'] . ' ' . $c['city'] . ' ' . $c['address'] . ' ' . $c['programs']);
      ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 es-animated campus-item"
             data-city="<?= htmlspecialchars(strtolower($c['city'])) ?>"
             data-search="<?= htmlspecialchars($searchBlob) ?>">
          <div class="es-campus-card">
            <div class="es-campus-inner">
              <!-- FRONT -->
              <div class="es-campus-front">
                <img class="es-card-img"
                     src="<?= htmlspecialchars($c['image']) ?>"
                     alt="<?= htmlspecialchars($c['name']) ?>"
                     onerror="this.src='https://images.pexels.com/photos/256490/pexels-photo-256490.jpeg?w=800&h=600&fit=crop'">
                <div class="es-card-body">
                  <div class="es-campus-title"><?= htmlspecialchars($c['name']) ?></div>
                  <div class="es-campus-sub"><?= htmlspecialchars($c['city']) ?> • <?= htmlspecialchars($c['address']) ?></div>
                  <div style="margin-top:10px;">
                    <span class="badge" style="background:var(--es-primary); color:#fff; border-radius:8px; font-weight:600; white-space:normal;"><?= htmlspecialchars($c['programs']) ?></span>
                  </div>
                </div>
              </div>

              <!-- BACK -->
              <div class="es-campus-back">
                <p><strong>Address:</strong> <a href="<?= htmlspecialchars($c['map_link']) ?>" target="_blank" class="text-warning"><?= htmlspecialchars($c['address']) ?></a></p>
                <p><strong>Hours:</strong> <?= htmlspecialchars($c['hours_weekdays']) ?> • <?= htmlspecialchars($c['hours_weekends']) ?></p>
                <p><strong>Days:</strong> <?= htmlspecialchars($c['days']) ?></p>
                <p><strong>Managed By:</strong> <?= htmlspecialchars($c['control']) ?></p>
                <p><strong>Highlight:</strong> <?= htmlspecialchars($c['achievements']) ?></p>
                <p class="es-contact mt-2">
                  <a href="tel:<?= htmlspecialchars($c['phone']) ?>" class="text-white me-2"><i class="bi bi-telephone-fill"></i> <?= htmlspecialchars($c['phone']) ?></a>
                </p>
                <div class="mt-2 d-flex gap-2">
                  <a href="https://wa.me/<?= $wa ?>" target="_blank" class="btn btn-success btn-sm fw-semibold"><i class="bi bi-whatsapp"></i> WhatsApp</a>
                  <a href="admission_detailes.php?campus=<?= urlencode($c['name']) ?>#applyOnline" class="btn btn-warning btn-sm fw-semibold text-dark">Apply</a>
                </div>
                <div style="position:absolute;right:12px;bottom:12px;">
                  <a title="Open in map" href="<?= htmlspecialchars($c['map_link']) ?>" target="_blank" class="btn btn-outline-light btn-sm"><i class="bi bi-geo-alt-fill"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div id="noCampusMsg" class="alert alert-info text-center mt-4 d-none">
      No campuses matched your filter. Try clearing the search box or selecting "All Cities".
    </div>

    <!-- MAP -->
    <div class="mt-5">
      <h4 style="color:var(--es-primary); font-weight:700;"><i class="bi bi-geo-alt-fill me-2"></i>All Campuses Map</h4>
      <div id="es-map" class="mt-3"></div>
    </div>

    <!-- CTA -->
    <div class="es-cta-wrap mt-4">
      <h5 style="color:var(--es-primary); font-weight:700;">Looking for admissions or campus tours?</h5>
      <p class="text-secondary">Contact our admissions team for details, campus visits, and enrollment guidance.</p>
      <a href="admission_detailes.php#applyOnline" class="btn btn-primary me-2" style="background:var(--es-primary); border-color:var(--es-primary);">Apply Online</a>
      <a href="contact_us.php" class="btn btn-outline-primary">Contact Admissions</a>
    </div>
  </div>
</section>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  const map = L.map('es-map', { zoomControl:true }).setView([30.3753, 69.3451], 5);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);

  const campuses = <?php
    $pins = array_map(function($c){
      return [
        'name'=>$c['name'],
        'lat'=>$c['lat'] ?? 0,
        'lng'=>$c['lng'] ?? 0,
        'address'=>$c['address'],
        'link'=>$c['map_link']
      ];
    }, $campuses);
    echo json_encode($pins, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
  ?>;

  const markers = [];
  campuses.forEach(c => {
    if (!c.lat || !c.lng) return;
    const m = L.marker([c.lat, c.lng]).addTo(map);
    m.bindPopup(`<div style="max-width:240px;"><strong style="color:<?= $primaryColor ?>;">${c.name}</strong><div style="font-size:0.9rem;margin-top:6px;">${c.address}</div><div style="margin-top:8px;"><a href="${c.link}" target="_blank" style="color:<?= $primaryColor ?>;font-weight:600;">Open in Maps</a></div></div>`);
    markers.push(m);
  });
  if (markers.length) {
    const group = L.featureGroup(markers);
    map.fitBounds(group.getBounds().pad(0.15));
  }

  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) e.target.classList.add('es-visible');
    });
  }, { threshold: 0.08 });
  document.querySelectorAll('.es-animated').forEach(el => io.observe(el));

  const cityFilter = document.getElementById('cityFilter');
  const campusSearch = document.getElementById('campusSearch');
  const resetBtn = document.getElementById('resetCampusFilter');
  const noCampusMsg = document.getElementById('noCampusMsg');

  function filterCampuses() {
    const city = cityFilter.value;
    const q = campusSearch.value.trim().toLowerCase();
    let count = 0;

    document.querySelectorAll('.campus-item').forEach(card => {
      const matchCity = city === 'all' || card.dataset.city === city;
      const matchQ = !q || card.dataset.search.includes(q);
      if (matchCity && matchQ) {
        card.style.display = '';
        card.classList.add('es-visible');
        count++;
      } else {
        card.style.display = 'none';
      }
    });
    noCampusMsg.classList.toggle('d-none', count > 0);
  }

  cityFilter.addEventListener('change', filterCampuses);
  campusSearch.addEventListener('input', filterCampuses);
  resetBtn.addEventListener('click', () => {
    cityFilter.value = 'all';
    campusSearch.value = '';
    filterCampuses();
  });
</script>
<?php include __DIR__ . '/footer.php'; ?>

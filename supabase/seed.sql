insert into public.persona (
    first_name, middle_initial, last_name, course, year, school,
    email, linkedin, github, contact_number, street_name, barangay,
    city, provincial_address, zip_code, objective, sex, profile_picture
)
select
    'Thiesha Gwyneth', 'M.', 'Bagnaan', 'Bachelor of Science in Computer Science', 3, 'Western Mindanao State University',
    'ae202402491@wmsu.edu.ph', 'https://www.linkedin.com/in/thiesha-gwyneth-bagnaan-54a409285', 'https://github.com/Ate-Gwenzie',
    '+63-994-753-6828', 'Sunrise Drive, Logoy Grade', 'Talon-Talon',
    'Zamboanga City', 'Philippines', 7000,
    'Motivated and detail-oriented Bachelor of Science in Computer Science student seeking On-the-Job Training opportunity to apply technical skills in web development/software development/database management/IT support while contributing to organizational goals and gaining practical industry experience.',
    'Female', 'profile-photo.png'
where not exists (select 1 from public.persona);

insert into public.competencies (group_name, items)
select v.group_name, v.items
from (values
    ('Programming Languages', 'Python, Java, C++, JavaScript, PHP, SQL, Kotlin'),
    ('Web Development', 'HTML, CSS'),
    ('Database Management', 'MySQL, SQLlite'),
    ('Software Tools & Platforms', 'Visual Studio Code, GitHub, Figma, Google Workspace, Android Studio'),
    ('Systems & Concepts', 'Object-Oriented Programming (OOP), Database Design, Data Structures, Algorithms, Web Development'),
    ('Soft Skills', 'Problem-solving, Communication, Teamwork, Time Management, Adaptability, Customer Service'),
    ('Frameworks & Libraries', 'Bootstrap, Room, Firebase SDK')
) as v(group_name, items)
where not exists (select 1 from public.competencies);

insert into public.education (course, school, year_start, year_end, type)
select v.course, v.school, v.year_start, v.year_end, v.type
from (values
    (null, 'Talon-Talon National High School', 2022, 2024, 'senior'),
    ('Bachelor of Science in Computer Science', 'Western Mindanao State University', 2024, 2028, 'tertiary')
) as v(course, school, year_start, year_end, type)
where not exists (select 1 from public.education);

insert into public.coursework (coursework_name)
select v.coursework_name
from (values
    ('Web Development & Mobile Application Development'),
    ('Database Systems & Management'),
    ('Data Structures & Algorithms'),
    ('Networking')
) as v(coursework_name)
where not exists (select 1 from public.coursework);

insert into public.certifications (cert_title, issuer, year)
select v.cert_title, v.issuer, v.year
from (values
    ('Build With AI Zamboanga Peninsula Participation Certificate', 'Google Development Zamboanga', 2025),
    ('Road to DEVFEST ZAMPEN Participation Certificate', 'Google Development Zamboanga', 2025)
) as v(cert_title, issuer, year)
where not exists (select 1 from public.certifications);

insert into public.projects (project_name, year_started, year_ended, description, achievement)
select v.project_name, v.year_started, v.year_ended, v.description, v.achievement
from (values
    (
        'Employee Daily Time Record System',
        2025,
        2025,
        'Aims to automate and simplify the tracking of employee attendance and work hours. Reduces manual errors, provides accurate real-time data for reporting and payroll, and improves monitoring of attendance and punctuality. Allows employees to view their own records and enables management to manage profiles, track check-ins/outs, calculate work hours and overtime, and generate daily, weekly, or monthly reports. Technologies Used: HTML, Bootstrap, JavaScript, MYSQL, PHP. Github Repository: https://github.com/Ate-Gwenzie/emp_dtr',
        'Improved system function and implementation to a total of 95%'
    ),
    (
        'PLANPAL',
        2025,
        2025,
        'Mobile application where users can create planners and manage time simultaneously, merging task management with personal reflection. Scope includes a high-performance visual calendar for scheduling, a robust notification engine for reliability, and a digital journaling system to facilitate long-term progress tracking and emotional well-being. Technologies Used: Kotlin, Room (SQLite), Jetpack Composer, Alarm Manager API.',
        'Improved mobile app function and implementation to a total of 100% and resulted in a more holistic user experience than standard calendar applications.'
    )
) as v(project_name, year_started, year_ended, description, achievement)
where not exists (select 1 from public.projects);

insert into public.skills (skill_name, proficientcy)
select v.skill_name, v.proficientcy
from (values
    ('C++', 'Intermediate'),
    ('PHP', 'Intermediate'),
    ('JAVA', 'Intermediate'),
    ('KOTLIN', 'Intermediate'),
    ('PYTHON', 'beginner')
) as v(skill_name, proficientcy)
where not exists (select 1 from public.skills);

insert into public.databases (data_name)
select v.data_name
from (values ('MYSQL'), ('SQLlite')) as v(data_name)
where not exists (select 1 from public.databases);

insert into public.tools (tools_name)
select v.tools_name
from (values
    ('Visual Studio Code'),
    ('GitHub'),
    ('Figma'),
    ('Google Workspace'),
    ('Android Studio')
) as v(tools_name)
where not exists (select 1 from public.tools);

insert into public.methods (method_name)
select v.method_name
from (values ('Agile'), ('Waterfall'), ('Prototype Method')) as v(method_name)
where not exists (select 1 from public.methods);

insert into public.technologies (tech_name)
select v.tech_name
from (values
    ('HTML'),
    ('CSS'),
    ('JAVASCRIPT'),
    ('Bootstrap'),
    ('Room'),
    ('Firebase SDK'),
    ('Jetpack Composer'),
    ('Alarm Manager API')
) as v(tech_name)
where not exists (select 1 from public.technologies);

insert into public.spoken_languages (language_name, proficiency)
select v.language_name, v.proficiency
from (values
    ('English', 'Fluent'),
    ('Filipino', 'Native'),
    ('Chavacano', 'Native')
) as v(language_name, proficiency)
where not exists (select 1 from public.spoken_languages);

insert into public.activities (act_name, position, year, description)
select v.act_name, v.position, v.year, v.description
from (values
    (
        'GDG on Campus Western Mindanao State University',
        'Member',
        2025,
        '2025-Present. Participated in workshops and coding events to enhance programming and software development skills. Contributed to team projects, including creating AI and collaborative coding challenges, improving practical problem-solving abilities.'
    ),
    (
        'GDG on Campus WMSU - InfoSession 2025',
        'Participant',
        2025,
        'Learned the fundamentals of hackathons and the importance of active engagement and collaboration in team-based problem-solving.'
    )
) as v(act_name, position, year, description)
where not exists (select 1 from public.activities);

insert into public.portfolio_references (name, position, institution, email, contact_number)
select v.name, v.position, v.institution, v.email, v.contact_number
from (values
    (
        'Shalimar B. Tahil, MEngged ICT',
        'Faculty Advisor/Instructor',
        'Western Mindanao State University',
        'tahil.salimar@wmsu.edu.ph',
        '+63 171777654'
    )
) as v(name, position, institution, email, contact_number)
where not exists (select 1 from public.portfolio_references);

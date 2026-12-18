<?php
$initialPhoto = 'profile.png';
$photoCandidates = glob(__DIR__ . '/profile-photo.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) ?: [];
if (!empty($photoCandidates)) {
    usort($photoCandidates, function ($a, $b) {
        return filemtime($b) <=> filemtime($a);
    });
    $initialPhoto = basename($photoCandidates[0]) . '?updated=' . filemtime($photoCandidates[0]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thiesha Bagnaan | Portfolio</title>
</head>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Times New Roman', Times, serif;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        color: #333;
        min-height: 100vh;
        padding: 36px 20px 56px;
        line-height: 1.6;
    }

    .container {
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
    }

    .header {
        text-align: center;
        margin-bottom: 28px;
        animation: fadeIn 0.7s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-16px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(24px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .header h2 {
        font-size: 2.35em;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .header p {
        color: #555;
        font-size: 1.05em;
        margin-top: 6px;
    }

    .section-nav {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
        margin-bottom: 28px;
        animation: fadeIn 0.8s ease-out;
    }

    .section-nav a {
        text-decoration: none;
        color: #555;
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid #e5e7eb;
        padding: 7px 15px;
        border-radius: 999px;
        font-size: 0.92em;
        font-weight: 600;
        transition: all 0.25s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .section-nav a:hover {
        color: white;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: transparent;
        transform: translateY(-2px);
    }

    .information_box,
    .documents_box {
        background: white;
        width: 100%;
        margin: 0 auto 30px;
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        animation: slideUp 0.8s ease-out;
    }

    .hero-top {
        display: flex;
        align-items: center;
        gap: 28px;
        padding-bottom: 28px;
        margin-bottom: 26px;
        border-bottom: 1px solid #e5e7eb;
    }

    .profile {
        width: 156px;
        height: 156px;
        flex-shrink: 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        overflow: hidden;
        border: 5px solid white;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .profile img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        display: block;
    }

    .hero-summary {
        flex: 1;
        min-width: 0;
    }

    .hero-summary h1 {
        font-size: 2em;
        color: #333;
        margin-bottom: 6px;
        line-height: 1.2;
    }

    .hero-course {
        color: #667eea;
        font-size: 1.12em;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .hero-school {
        color: #666;
        font-size: 1em;
        margin-bottom: 14px;
    }

    .hero-links {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .hero-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 13px;
        border-radius: 999px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        color: #555;
        font-size: 0.9em;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    a.hero-chip:hover {
        border-color: #667eea;
        color: #667eea;
        transform: translateY(-1px);
    }

    .information_box h3,
    .documents_box h3 {
        font-size: 1.55em;
        color: #333;
        margin-bottom: 20px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .documents_box h3 {
        justify-content: center;
        font-size: 1.75em;
        margin-bottom: 28px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px 24px;
    }

    .info-item {
        padding: 10px 14px;
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 10px;
    }

    .info-item.is-full {
        grid-column: 1 / -1;
    }

    .info-label {
        display: block;
        color: #667eea;
        font-size: 0.85em;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 3px;
    }

    .info-value {
        color: #333;
        font-size: 0.98em;
        word-break: break-word;
    }

    .info-value a {
        color: #667eea;
        text-decoration: none;
    }

    .info-value a:hover {
        color: #764ba2;
        text-decoration: underline;
    }

    .load-notice {
        margin-top: 16px;
        padding: 10px 14px;
        border-radius: 8px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 0.92em;
    }

    .load-notice:empty {
        display: none;
    }

    .document-section {
        margin-bottom: 32px;
        scroll-margin-top: 20px;
    }

    .document-section:last-child {
        margin-bottom: 0;
    }

    .document-section h4 {
        color: #667eea;
        font-size: 1.18em;
        margin-bottom: 14px;
        padding-bottom: 8px;
        border-bottom: 2px solid #eef2f7;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .objective-box {
        background: #f8fafc;
        border-left: 4px solid #667eea;
        padding: 16px 20px;
        border-radius: 0 12px 12px 0;
        color: #444;
        font-size: 1.03em;
        line-height: 1.7;
        white-space: pre-line;
    }

    .competency-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .competency-card {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 10px;
        padding: 12px 16px;
    }

    .competency-card strong {
        display: block;
        color: #764ba2;
        margin-bottom: 4px;
        font-size: 0.98em;
    }

    .competency-card span {
        color: #555;
        font-size: 0.96em;
    }

    .cards-stack {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .entry-card {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 12px;
        padding: 16px 18px;
    }

    .entry-header {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px 14px;
        margin-bottom: 6px;
    }

    .entry-title {
        color: #333;
        font-size: 1.08em;
        font-weight: 700;
    }

    .entry-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.14) 0%, rgba(118, 75, 162, 0.14) 100%);
        color: #667eea;
        font-size: 0.85em;
        font-weight: 700;
    }

    .entry-subtitle {
        color: #666;
        font-size: 0.95em;
        margin-bottom: 6px;
    }

    .entry-desc {
        color: #555;
        line-height: 1.65;
        white-space: pre-line;
    }

    .entry-highlight {
        margin-top: 10px;
        padding: 8px 12px;
        border-radius: 8px;
        background: rgba(102, 126, 234, 0.08);
        color: #4c51bf;
        font-size: 0.94em;
        font-weight: 600;
    }

    .edu-extras {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-top: 16px;
    }

    .edu-subcard {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 12px;
        padding: 16px 18px;
    }

    .edu-subcard h5 {
        color: #764ba2;
        font-size: 1em;
        margin-bottom: 10px;
        padding-bottom: 6px;
        border-bottom: 1px solid #e5e7eb;
    }

    .clean-list {
        margin: 0 0 0 18px;
        color: #555;
    }

    .clean-list li {
        margin-bottom: 6px;
    }

    .clean-list li:last-child {
        margin-bottom: 0;
    }

    .skills-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .skill-category {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 12px;
        padding: 16px 18px;
    }

    .skill-category strong {
        display: block;
        color: #764ba2;
        font-size: 1em;
        margin-bottom: 10px;
        padding-bottom: 6px;
        border-bottom: 1px solid #e5e7eb;
    }

    .tag-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .tag-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        background: white;
        border: 1px solid #e5e7eb;
        color: #444;
        font-size: 0.92em;
    }

    .tag-level {
        color: #667eea;
        font-size: 0.85em;
        font-weight: 700;
    }

    .ref-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .ref-contact {
        margin-top: 6px;
        font-size: 0.94em;
        color: #555;
    }

    .ref-contact a {
        color: #667eea;
        text-decoration: none;
    }

    .ref-contact a:hover {
        text-decoration: underline;
    }

    .empty-note {
        color: #666;
        font-style: italic;
    }

    .footer {
        text-align: center;
        color: #555;
        font-size: 0.92em;
        margin-top: 10px;
    }

    @media (max-width: 768px) {
        .header h2 {
            font-size: 1.9em;
        }

        .information_box,
        .documents_box {
            padding: 24px;
        }

        .hero-top {
            flex-direction: column;
            text-align: center;
        }

        .hero-links {
            justify-content: center;
        }

        .info-grid,
        .competency-grid,
        .edu-extras,
        .skills-grid,
        .ref-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<body>
    <div class="container">
        <header class="header">
            <h2>ONLINE PORTFOLIO</h2>
            <p>Curriculum Vitae &amp; Technical Profile</p>
        </header>

        <nav class="section-nav" aria-label="Portfolio sections">
            <a href="#personal">Personal Info</a>
            <a href="#objective">Objective</a>
            <a href="#competencies">Competencies</a>
            <a href="#education">Education</a>
            <a href="#projects">Projects</a>
            <a href="#skills">Skills</a>
            <a href="#activities">Leadership</a>
            <a href="#references">References</a>
        </nav>

        <section class="information_box" id="personal">
            <div class="hero-top">
                <div class="profile">
                    <img id="profile-image" src="<?php echo htmlspecialchars($initialPhoto, ENT_QUOTES, 'UTF-8'); ?>" alt="Profile photo">
                </div>
                <div class="hero-summary">
                    <h1 id="hero-name">Loading...</h1>
                    <p class="hero-course" id="hero-course"></p>
                    <p class="hero-school" id="hero-school"></p>
                    <div class="hero-links" id="hero-links"></div>
                </div>
            </div>

            <h3>Personal Information</h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Full Name</span>
                    <span class="info-value" data-field="name"></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Course &amp; Year</span>
                    <span class="info-value" data-field="course_year"></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Institution</span>
                    <span class="info-value" data-field="school"></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Gender</span>
                    <span class="info-value" data-field="sex"></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email</span>
                    <span class="info-value" data-field="email"></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Contact Number</span>
                    <span class="info-value" data-field="contact_number"></span>
                </div>
                <div class="info-item">
                    <span class="info-label">LinkedIn</span>
                    <span class="info-value" data-field="linkedin"></span>
                </div>
                <div class="info-item">
                    <span class="info-label">GitHub</span>
                    <span class="info-value" data-field="github"></span>
                </div>
                <div class="info-item is-full">
                    <span class="info-label">Address</span>
                    <span class="info-value" data-field="address"></span>
                </div>
                <div class="info-item is-full">
                    <span class="info-label">Core Skills</span>
                    <span class="info-value" data-field="skills"></span>
                </div>
            </div>
            <p class="load-notice" id="load-notice" aria-live="polite"></p>
        </section>

        <main class="documents_box">
            <h3>Qualifications &amp; Experience</h3>

            <section class="document-section" id="objective">
                <h4>Professional Objective</h4>
                <div class="objective-box" id="objective-display">None</div>
            </section>

            <section class="document-section" id="competencies">
                <h4>Core Competencies</h4>
                <div id="competencies-list"></div>
            </section>

            <section class="document-section" id="education">
                <h4>Education</h4>
                <div id="education-list"></div>
                <div class="edu-extras">
                    <div class="edu-subcard">
                        <h5>Relevant Coursework</h5>
                        <div id="coursework-list"></div>
                    </div>
                    <div class="edu-subcard">
                        <h5>Certifications &amp; Training</h5>
                        <div id="certifications-list"></div>
                    </div>
                </div>
            </section>

            <section class="document-section" id="projects">
                <h4>Academic &amp; Technical Projects</h4>
                <div id="projects-list"></div>
            </section>

            <section class="document-section" id="skills">
                <h4>Skills &amp; Proficiencies</h4>
                <div class="skills-grid">
                    <div class="skill-category">
                        <strong>Programming &amp; Technical Skills</strong>
                        <div id="skills-list"></div>
                    </div>
                    <div class="skill-category">
                        <strong>Databases</strong>
                        <div id="databases-list"></div>
                    </div>
                    <div class="skill-category">
                        <strong>Software Tools &amp; Platforms</strong>
                        <div id="tools-list"></div>
                    </div>
                    <div class="skill-category">
                        <strong>Methodologies</strong>
                        <div id="methods-list"></div>
                    </div>
                    <div class="skill-category">
                        <strong>Technologies &amp; Frameworks</strong>
                        <div id="technologies-list"></div>
                    </div>
                    <div class="skill-category">
                        <strong>Spoken Languages</strong>
                        <div id="spoken_languages-list"></div>
                    </div>
                </div>
            </section>

            <section class="document-section" id="activities">
                <h4>Extracurricular Activities &amp; Leadership</h4>
                <div id="activities-list"></div>
            </section>

            <section class="document-section" id="references">
                <h4>References</h4>
                <div id="portfolio_references-list"></div>
            </section>
        </main>

        <footer class="footer">
            <span id="footer-owner">Online Portfolio</span>
        </footer>
    </div>

    <script>
        const apiUrl = 'api/user_api.php';
        const defaultPhoto = <?php echo json_encode($initialPhoto); ?>;

        function createEl(tag, className, text) {
            const el = document.createElement(tag);
            if (className) el.className = className;
            if (text !== undefined && text !== null) el.textContent = text;
            return el;
        }

        function createLink(href, label) {
            const a = document.createElement('a');
            a.href = href;
            a.textContent = label;
            if (/^https?:\/\//i.test(href)) {
                a.target = '_blank';
                a.rel = 'noopener noreferrer';
            }
            return a;
        }

        function setFieldContent(element, field, value) {
            const text = value || 'None';
            element.innerHTML = '';
            if ((field === 'linkedin' || field === 'github') && /^https?:\/\//i.test(text)) {
                element.appendChild(createLink(text, text));
            } else if (field === 'email' && text !== 'None' && text.includes('@')) {
                element.appendChild(createLink('mailto:' + text, text));
            } else {
                element.textContent = text;
            }
        }

        function addressFrom(data) {
            return [
                data.street_name,
                data.barangay,
                data.city,
                data.provincial_address,
                data.zip_code && Number(data.zip_code) !== 0 ? data.zip_code : ''
            ].filter(Boolean).join(', ');
        }

        function renderEmpty(container, message = 'None listed.') {
            container.innerHTML = '';
            container.appendChild(createEl('p', 'empty-note', message));
        }

        function renderHeroAndPersonal(data, skills, photo) {
            data = data || {};
            const fullName = [data.first_name, data.middle_initial, data.last_name].filter(Boolean).join(' ') || 'Portfolio Owner';
            const courseYear = [data.course, data.year && Number(data.year) !== 0 ? 'Year ' + data.year : ''].filter(Boolean).join(' • ');
            const schoolLoc = [data.school, data.city].filter(Boolean).join(' | ');
            const skillNames = (skills || []).map((s) => s.skill_name).filter(Boolean).join(', ');

            document.getElementById('hero-name').textContent = fullName;
            document.getElementById('hero-course').textContent = courseYear;
            document.getElementById('hero-school').textContent = schoolLoc;
            document.getElementById('footer-owner').textContent = fullName + ' — Online Portfolio';

            const linksContainer = document.getElementById('hero-links');
            linksContainer.innerHTML = '';
            if (data.email) {
                const chip = createLink('mailto:' + data.email, data.email);
                chip.className = 'hero-chip';
                linksContainer.appendChild(chip);
            }
            if (data.contact_number) {
                linksContainer.appendChild(createEl('span', 'hero-chip', data.contact_number));
            }
            if (data.linkedin && /^https?:\/\//i.test(data.linkedin)) {
                const chip = createLink(data.linkedin, 'LinkedIn');
                chip.className = 'hero-chip';
                linksContainer.appendChild(chip);
            }
            if (data.github && /^https?:\/\//i.test(data.github)) {
                const chip = createLink(data.github, 'GitHub');
                chip.className = 'hero-chip';
                linksContainer.appendChild(chip);
            }

            const displayData = {
                name: fullName,
                course_year: courseYear || 'None',
                school: data.school,
                sex: data.sex,
                email: data.email,
                linkedin: data.linkedin,
                github: data.github,
                contact_number: data.contact_number,
                address: addressFrom(data) || 'None',
                skills: skillNames || 'None'
            };

            document.querySelectorAll('[data-field]').forEach((el) => {
                setFieldContent(el, el.dataset.field, displayData[el.dataset.field]);
            });

            document.getElementById('objective-display').textContent = data.objective || 'None';
            if (photo) {
                document.getElementById('profile-image').src = photo;
            }
        }

        function renderCompetencies(items) {
            const container = document.getElementById('competencies-list');
            if (!items || items.length === 0) return renderEmpty(container);
            const grid = createEl('div', 'competency-grid');
            items.forEach((row) => {
                const card = createEl('div', 'competency-card');
                card.appendChild(createEl('strong', '', row.group_name));
                card.appendChild(createEl('span', '', row.items));
                grid.appendChild(card);
            });
            container.innerHTML = '';
            container.appendChild(grid);
        }

        function renderEducation(items, profile) {
            const container = document.getElementById('education-list');
            const list = Array.isArray(items) ? items.slice() : [];
            if (list.length === 0 && profile && (profile.course || profile.school)) {
                list.push({
                    course: profile.course,
                    school: profile.school,
                    year_start: '',
                    year_end: '',
                    type: profile.year ? 'Year ' + profile.year : ''
                });
            }
            if (list.length === 0) return renderEmpty(container);
            list.sort((a, b) => Number(b.year_end || 0) - Number(a.year_end || 0));

            const stack = createEl('div', 'cards-stack');
            list.forEach((row) => {
                const card = createEl('div', 'entry-card');
                const header = createEl('div', 'entry-header');
                header.appendChild(createEl('span', 'entry-title', row.course || row.school));
                const years = row.year_start && row.year_end ? `${row.year_start} – ${row.year_end}` : '';
                if (years || row.type) {
                    const label = [years, row.type ? row.type.charAt(0).toUpperCase() + row.type.slice(1) : ''].filter(Boolean).join(' • ');
                    header.appendChild(createEl('span', 'entry-badge', label));
                }
                card.appendChild(header);
                if (row.course && row.school) {
                    card.appendChild(createEl('div', 'entry-subtitle', row.school));
                }
                stack.appendChild(card);
            });
            container.innerHTML = '';
            container.appendChild(stack);
        }

        function renderCoursework(items) {
            const container = document.getElementById('coursework-list');
            if (!items || items.length === 0) return renderEmpty(container);
            const ul = createEl('ul', 'clean-list');
            items.forEach((row) => ul.appendChild(createEl('li', '', row.coursework_name)));
            container.innerHTML = '';
            container.appendChild(ul);
        }

        function renderCertifications(items) {
            const container = document.getElementById('certifications-list');
            if (!items || items.length === 0) return renderEmpty(container);
            const ul = createEl('ul', 'clean-list');
            items.forEach((row) => ul.appendChild(createEl('li', '', `${row.cert_title} — ${row.issuer} (${row.year})`)));
            container.innerHTML = '';
            container.appendChild(ul);
        }

        function renderProjects(items) {
            const container = document.getElementById('projects-list');
            if (!items || items.length === 0) return renderEmpty(container);
            const stack = createEl('div', 'cards-stack');
            items.forEach((row) => {
                const card = createEl('div', 'entry-card');
                const header = createEl('div', 'entry-header');
                header.appendChild(createEl('span', 'entry-title', row.project_name));
                const years = row.year_started === row.year_ended ? String(row.year_started) : `${row.year_started} – ${row.year_ended}`;
                header.appendChild(createEl('span', 'entry-badge', years));
                card.appendChild(header);
                if (row.description) {
                    card.appendChild(createEl('p', 'entry-desc', row.description));
                }
                if (row.achievement) {
                    card.appendChild(createEl('div', 'entry-highlight', 'Key Achievement: ' + row.achievement));
                }
                stack.appendChild(card);
            });
            container.innerHTML = '';
            container.appendChild(stack);
        }

        function renderPills(containerId, items, labelFn, subFn = null) {
            const container = document.getElementById(containerId);
            if (!items || items.length === 0) return renderEmpty(container);
            const wrap = createEl('div', 'tag-list');
            items.forEach((row) => {
                const pill = createEl('span', 'tag-pill');
                pill.appendChild(document.createTextNode(labelFn(row)));
                if (subFn) {
                    const sub = subFn(row);
                    if (sub) pill.appendChild(createEl('span', 'tag-level', sub));
                }
                wrap.appendChild(pill);
            });
            container.innerHTML = '';
            container.appendChild(wrap);
        }

        function renderActivities(items) {
            const container = document.getElementById('activities-list');
            if (!items || items.length === 0) return renderEmpty(container);
            const stack = createEl('div', 'cards-stack');
            items.forEach((row) => {
                const card = createEl('div', 'entry-card');
                const header = createEl('div', 'entry-header');
                header.appendChild(createEl('span', 'entry-title', row.act_name));
                header.appendChild(createEl('span', 'entry-badge', `${row.position} • ${row.year}`));
                card.appendChild(header);
                if (row.description) {
                    card.appendChild(createEl('p', 'entry-desc', row.description));
                }
                stack.appendChild(card);
            });
            container.innerHTML = '';
            container.appendChild(stack);
        }

        function renderReferences(items) {
            const container = document.getElementById('portfolio_references-list');
            if (!items || items.length === 0) return renderEmpty(container, 'Available upon request.');
            const grid = createEl('div', 'ref-grid');
            items.forEach((row) => {
                const card = createEl('div', 'entry-card');
                card.appendChild(createEl('div', 'entry-title', row.name));
                card.appendChild(createEl('div', 'entry-subtitle', `${row.position} • ${row.institution}`));
                if (row.email || row.contact_number) {
                    const contact = createEl('div', 'ref-contact');
                    if (row.email) contact.appendChild(createLink('mailto:' + row.email, row.email));
                    if (row.email && row.contact_number) contact.appendChild(document.createTextNode(' | '));
                    if (row.contact_number) contact.appendChild(document.createTextNode(row.contact_number));
                    card.appendChild(contact);
                }
                grid.appendChild(card);
            });
            container.innerHTML = '';
            container.appendChild(grid);
        }

        async function loadPortfolio() {
            const notice = document.getElementById('load-notice');
            try {
                const response = await fetch(apiUrl);
                const result = await response.json();
                if (!response.ok || result.status !== 'success') {
                    throw new Error(result.message || 'Unable to load portfolio data.');
                }

                const profile = result.profiles && result.profiles[0] ? result.profiles[0] : null;
                renderHeroAndPersonal(profile, result.skills || [], result.photo || defaultPhoto);
                renderCompetencies(result.competencies || []);
                renderEducation(result.education || [], profile);
                renderCoursework(result.coursework || []);
                renderCertifications(result.certifications || []);
                renderProjects(result.projects || []);
                renderPills('skills-list', result.skills || [], (r) => r.skill_name, (r) => r.proficientcy);
                renderPills('databases-list', result.databases || [], (r) => r.data_name);
                renderPills('tools-list', result.tools || [], (r) => r.tools_name);
                renderPills('methods-list', result.methods || [], (r) => r.method_name);
                renderPills('technologies-list', result.technologies || [], (r) => r.tech_name);
                renderPills('spoken_languages-list', result.spoken_languages || [], (r) => r.language_name, (r) => r.proficiency);
                renderActivities(result.activities || []);
                renderReferences(result.portfolio_references || []);
                notice.textContent = profile ? '' : 'No profile record found in the database.';
            } catch (error) {
                renderHeroAndPersonal(null, [], defaultPhoto);
                notice.textContent = 'Database connection unavailable. Please ensure XAMPP is running.';
            }
        }

        loadPortfolio();
    </script>
</body>
</html>

<?php

class PortfolioModel {
    
    public function getPersonalData() {
        return [
            'name' => 'Your Name Here',
            'title' => 'Web Developer & Designer',
            'goals' => 'To build functional websites and learn new technologies.',
            'summary' => 'A motivated developer looking to start a career in the tech industry. I have experience in various web technologies and enjoy solving problems.',
            'birthdate' => 'January 1, 2000',
            'location' => 'Your City, Country',
            'email' => 'youremail@example.com'
        ];
    }

    public function getSkills() {
        return ['Skill 1', 'Skill 2', 'Skill 3', 'Skill 4', 'Skill 5'];
    }

    public function getHobbies() {
        return ['Hobby 1', 'Hobby 2', 'Hobby 3'];
    }

    public function getEducation() {
        return [
            [
                'degree' => 'Bachelor of Science in Computer Science',
                'school' => 'University Name',
                'year' => '2023 - Present',
                'details' => 'University Scholar<br>
                              <b>GPA:</b> 1.5'
            ],
            [
                'degree' => 'High School Diploma',
                'school' => 'High School Name',
                'year' => '2017 - 2023',
                'details' => 'Graduated with Honors'
            ]
        ];
    }

    public function getTrainings() {
        return [
            [
                'title' => 'Training Title 1',
                'organizer' => 'Organization Name',
                'date' => 'Month Year'
            ],
            [
                'title' => 'Training Title 2',
                'organizer' => 'Organization Name',
                'date' => 'Month Year'
            ]
        ];
    }

    public function getExperiences() {
        return [
            [
                'title' => '<b style="color: var(--primary);">Job Title 1</b>',
                'place' => 'Company Name',
                'date' => 'Year - Present',
                'desc' => 'Description of your responsibilities and achievements.'
            ],
            [
                'title' => '<b style="color: var(--primary);">Job Title 2</b>',
                'place' => 'Company Name',
                'date' => 'Month Year',
                'desc' => 'Description of what you did there.'
            ]
        ];
    }

    public function getProjects() {
        return [
            [
                'name' => 'Project Name 1',
                'role' => 'Lead Developer',
                'tech' => 'Language 1, Language 2',
                'desc' => 'Short description of the project.'
            ],
            [
                'name' => 'Project Name 2',
                'role' => 'Frontend Developer',
                'tech' => 'HTML, CSS',
                'desc' => 'Short description of the project.'
            ],
             [
                'name' => 'Project Name 3',
                'role' => 'Backend Developer',
                'tech' => 'PHP, MySQL',
                'desc' => 'Short description of the project.'
            ]
        ];
    }

    public function getOrganizations() {
        return [
            [
                'name' => 'Organization Name 1',
                'role' => 'Your Role',
                'years' => 'Year - Year'
            ],
            [
                'name' => 'Organization Name 2',
                'role' => 'Your Role',
                'years' => 'Year - Year'
            ]
        ];
    }

    public function getCertifications() {
        return [
            ['title' => 'Certification Title 1', 'held_at' => 'Location', 'date' => 'Date'],
            ['title' => 'Certification Title 2', 'held_at' => 'Location', 'date' => 'Date']      
        ];
    }

    public function getSocials() {
        return [
            ['name' => 'Facebook', 'url' => '#', 'icon' => 'fa-facebook-f'],
            ['name' => 'Instagram', 'url' => '#', 'icon' => 'fa-instagram'],
            ['name' => 'LinkedIn', 'url' => '#', 'icon' => 'fa-linkedin-in'],
            ['name' => 'GitHub', 'url' => '#', 'icon' => 'fa-github']
        ];
    }
}
?>
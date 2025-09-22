# Database Schema Design

Based on the functional requirements, we need the following entities:

## 1. Programs (already exists)
- program_id (PK)
- program_name_th
- program_name_en
- degree_th
- degree_en
- credits_required
- language_th
- tuition_fee
- curriculum_year
- timestamps

## 2. Activities
- activity_id (PK)
- program_id (FK)
- title_th
- title_en
- description_th
- description_en
- activity_date
- timestamps

## 3. Faculty Members
- faculty_id (PK)
- program_id (FK)
- name_th
- name_en
- position_th
- position_en
- email
- phone
- biography_th
- biography_en
- display_order
- timestamps

## 4. Faculty Research
- research_id (PK)
- faculty_id (FK)
- title_th
- title_en
- description_th
- description_en
- publication_date
- timestamps

## 5. Career Opportunities
- opportunity_id (PK)
- program_id (FK)
- title_th
- title_en
- description_th
- description_en
- timestamps

## 6. Laboratories
- lab_id (PK)
- program_id (FK)
- name_th
- name_en
- description_th
- description_en
- timestamps

## 7. Student Works
- work_id (PK)
- program_id (FK)
- title_th
- title_en
- description_th
- description_en
- student_names
- year
- timestamps

## 8. Alumni
- alumnus_id (PK)
- program_id (FK)
- name_th
- name_en
- position_th
- position_en
- company_th
- company_en
- biography_th
- biography_en
- timestamps

## 9. Videos
- video_id (PK)
- program_id (FK)
- title_th
- title_en
- url
- description_th
- description_en
- is_primary
- timestamps

## 10. Media (Polymorphic)
- media_id (PK)
- mediaable_id
- mediaable_type
- file_path
- file_type
- is_cover
- timestamps
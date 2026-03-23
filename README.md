#Event Management System - Group 6
#Midterm Output
#City College of Calamba

| ROLE | MEMBER|
|------|-------|
|Database Designer | Tamayo, John Clifford Y. |
|Model Developer   | Credo, Alyssa Joy M. |
|CRUD API Developer | Paclibar, Zyfred Lorenz P. |
|Relationship API Developer | Estojero, Jessica Mae v. |
|Data Analytics API Developer  | Maagad, kristina Cassandra |
|Documentation & Testing  | Credo, Alyssa Joy M. |

#Setup

    #Enable PostgreSQL in Xampp
        -> Xampp Control Panel
        -> Start Apache
        -> Open "Config"
        -> Select "php.ini"
        -> Uncomment: "extension = pdo_pgsql" and "extension = pgsql"
        -> Restart Apache

    #Database
        -> Open pgAdmin 4
        -> Create Database: "event_management_db"
        -> Import "database/database.sql"

    #Database Connection
        -> Open "Database.php"
        -> Update Password: "$Password = "10092003";"

#CRUD Operations (EVENT)
| Action | Method | Endpoint URL | Body (JSON) |
|--------|--------|--------------|-------------|
| Create | POST | http://localhost/group6_midterm_output /api/create_event.php | {"title":"Midterm","event_date":"2026-03-18","location":"CCC"} |
| Read | GET | http://localhost/group6_midterm_output/api/read_events.php | {
    "records": [
        {
            "id": 3,
            "title": "third Postgres Event",
            "date": "2026-03-20 10:00:00",
            "location": "CCC Room 3"
        },
        {
            "id": 4,
            "title": "third Postgres Event",
            "date": "2026-03-20 10:00:00",
            "location": "CCC Room 3"
        },
        {
            "id": 2,
            "title": "Midterm Presentation (Updated)",
            "date": "2026-03-25 09:00:00",
            "location": "CCC Lab 1"
        }
    ]
} |
| Update | PUT | http://localhost/group6_midterm_output /api/update_event.php | {"id":1, "title":"New Title"} | 
| Delete | POST | http://localhost/group6_midterm_output /api/delete_event.php | {"id":1} |

#Crud Operation (PARTICIPANT)
| Action | Method | Endpoint URL | Body (JSON) |
|--------|--------|--------------|-------------|
| Update | POST | http://localhost/group6_midterm_output /api/create_participant.php | {"full_name":"Alysa","email":"credo@ex.com"} |
| Read | GET | http://localhost/group6_midterm_output /api/read_participants.php | {
    "records": [
        {
            "id": 5,
            "full_name": "John Clifford Tamayo",
            "email": "Tamayo@example.com",
            "created_at": "2026-03-18 19:43:22.473312"
        },
        {
            "id": 4,
            "full_name": "Jessica Mae Estojero",
            "email": "Estojero@example.com",
            "created_at": "2026-03-18 19:42:45.446547"
        },
        {
            "id": 3,
            "full_name": "Zyfred Lorenz Paclibar",
            "email": "Paclibar@example.com",
            "created_at": "2026-03-18 19:42:01.546609"
        },
        {
            "id": 2,
            "full_name": "Kristina Cassandra Maagad",
            "email": "Maagad@example.com",
            "created_at": "2026-03-18 19:41:23.134029"
        },
        {
            "id": 1,
            "full_name": "Alysa Joy Credo",
            "email": "Credo@example.com",
            "created_at": "2026-03-18 19:40:30.47447"
        }
    ]
} | 
| Update | PUT or POST | http://localhost/group6_midterm_output/api/update_participant.php | {
    "id": 1,
    "full_name": "Updated Name",
    "email": "updated@email.com"
} | 
| Delete | POST or DELETE | http://localhost/group6_midterm_output/api/delete_participant.php | {
    "id": 1
} | 

#Relationship & Analytics
| Action | Method | Endpoint URL | Body (JSON) |
|--------|--------|--------------|-------------|
| Register  | POST | http://localhost/group6_midterm_output/api/register_to_event.php | {
    "event_id": #,
    "participant_id": #
} |
| Popular | GET | http://localhost/group6_midterm_output /api/most_popular_event.php | Shows event with most attendees | 
| Total | GET | http://localhost/group6_midterm_output /api/get_total_registration.php | Total count of all sign-ups | 



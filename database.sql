USE coachprov3;

CREATE TYPE user_role AS ENUM ('athlete', 'coach');
CREATE TYPE availability_status AS ENUM ('available', 'booked');
CREATE TYPE booking_status AS ENUM ('pending', 'accepted', 'rejected', 'canceled');



CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(60) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role user_role NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE coach_profiles (
    id SERIAL PRIMARY KEY,
    user_id INT NOT NULL,
    description TEXT,
    experience_years INT NOT NULL,
    certifications VARCHAR(255),
    photo TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


CREATE TABLE sports (
    id SERIAL PRIMARY KEY,
    sport_name VARCHAR(50) NOT NULL
);


CREATE TABLE coach_sports (
    coach_profile_id INT NOT NULL,
    sport_id INT NOT NULL,
    PRIMARY KEY (coach_profile_id, sport_id),
    FOREIGN KEY (coach_profile_id) REFERENCES coach_profiles(id) ON DELETE CASCADE,
    FOREIGN KEY (sport_id) REFERENCES sports(id) ON DELETE CASCADE
);


CREATE TABLE availabilities (
    id SERIAL PRIMARY KEY,
    coach_id INT NOT NULL,
    date_avb DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    status availability_status DEFAULT 'available',
    FOREIGN KEY (coach_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
    id SERIAL PRIMARY KEY,
    athlete_id INT NOT NULL,
    coach_id INT NOT NULL,
    availability_id INT NOT NULL,
    status booking_status DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (athlete_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (coach_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (availability_id) REFERENCES availabilities(id) ON DELETE CASCADE
);





INSERT INTO users (username, email, password, role) VALUES
('coach_john', 'john@coach.com', 'password', 'coach'),
('coach_sara', 'sara@coach.com', 'password', 'coach'),
('coach_mike', 'mike@coach.com', 'password', 'coach'),

('athlete_ali', 'ali@athlete.com', 'password', 'athlete'),
('athlete_nora', 'nora@athlete.com', 'password', 'athlete'),
('athlete_yassine', 'yassine@athlete.com', 'password', 'athlete');



INSERT INTO coach_profiles (user_id, description, experience_years, certifications, photo) VALUES
(10, 'Fitness and strength training coach', 5, 'NASM CPT', 'john.jpg'),
(11, 'Yoga and wellness coach', 7, 'Yoga Alliance RYT-500', 'sara.jpg'),
(12, 'Football conditioning coach', 10, 'UEFA C License', 'mike.jpg');



INSERT INTO sports (sport_name) VALUES
('Fitness'),
('Yoga'),
('Football'),
('CrossFit'),
('Pilates');


INSERT INTO coach_sports (coach_profile_id, sport_id) VALUES
(5, 1), -- John → Fitness
(5, 4), -- John → CrossFit
(6, 2), -- Sara → Yoga
(6, 5), -- Sara → Pilates
(7, 3); -- Mike → Football



INSERT INTO availabilities (coach_id, date_avb, start_time, end_time, status) VALUES
(10, '2025-01-05', '09:00:00', '10:00:00', 'available'),
(10, '2025-01-05', '10:00:00', '11:00:00', 'booked'),

(11, '2025-01-06', '14:00:00', '15:30:00', 'available'),
(11, '2025-01-06', '16:00:00', '17:00:00', 'available'),

(12, '2025-01-07', '18:00:00', '19:30:00', 'available');





INSERT INTO bookings (athlete_id, coach_id, availability_id, status) VALUES
(13, 10, 6, 'accepted'),   -- Ali booked John
(14, 11, 10, 'pending'),    -- Nora booked Sara
(15, 12, 8, 'rejected');   -- Yassine booked Mike




-- sudo -u postgres psql
-- \c coachprov3
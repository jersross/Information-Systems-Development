SET @ORIG_FOREIGN_KEY_CHECKS = @@FOREIGN_KEY_CHECKS;
SET FOREIGN_KEY_CHECKS = 0;

SET @ORIG_UNIQUE_CHECKS = @@UNIQUE_CHECKS;
SET UNIQUE_CHECKS = 0;

SET @ORIG_TIME_ZONE = @@TIME_ZONE;
SET TIME_ZONE = '+00:00';

SET @ORIG_SQL_MODE = @@SQL_MODE;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

DROP TABLE IF EXISTS listing_log;
DROP TABLE IF EXISTS favorite_listings;
DROP TABLE IF EXISTS map;
DROP TABLE IF EXISTS listing_image;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS realtor;
DROP TABLE IF EXISTS user;
DROP TABLE IF EXISTS listing;
DROP TABLE IF EXISTS preferences;
DROP TABLE IF EXISTS data_location;




CREATE TABLE user (
    id int(11) NOT NULL AUTO_INCREMENT,
    oauth_uid varchar(25) CHARACTER SET utf8 NOT NULL DEFAULT '',
    full_name varchar(50) CHARACTER SET utf8 NOT NULL DEFAULT '',
    first_name varchar(50) CHARACTER SET utf8 NOT NULL DEFAULT '',
    last_name varchar(50) CHARACTER SET utf8 NOT NULL DEFAULT '',  
    email varchar(128) CHARACTER SET utf8 NOT NULL DEFAULT '',
    verifiedEmail int(11) NOT NULL DEFAULT 0,
    picture varchar(255) CHARACTER SET utf8 NULL DEFAULT NULL,
    user_type varchar(200) NULL DEFAULT '',
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE realtor (
    userid int(11) NOT NULL,
    p_address varchar(128) NOT NULL DEFAULT '',
    s_address varchar (128) NOT NULL DEFAULT '',
    city varchar(64) NOT NULL DEFAULT '',
    state char(20) NOT NULL DEFAULT '',
    zip char(5) NOT NULL DEFAULT '',
    phone char(10) DEFAULT NULL,
    company varchar(128) DEFAULT NULL,
    active tinyint(1) DEFAULT 0,
    activation_code varchar(255) NOT NULL DEFAULT "",
    FOREIGN KEY (userid) REFERENCES user(id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE listing (
    id int(11) NOT NULL AUTO_INCREMENT,
    realtorid int(11) NOT NULL,
    listingname varchar(128) NOT NULL DEFAULT '',
    price int(10) NOT NULL DEFAULT 0,
    bedrooms varchar(50) NOT NULL DEFAULT '',
    bathrooms varchar(50) NOT NULL DEFAULT '',
    squareft varchar(50) NOT NULL DEFAULT '',
    description TEXT NOT NULL DEFAULT '',
    address1 varchar(255) NOT NULL DEFAULT '',
    address2 varchar(255) NULL DEFAULT '',
    state varchar(255) NOT NULL DEFAULT 'Indiana',
    city varchar(255) NOT NULL DEFAULT 'Bloomington',
    zip varchar(255) NOT NULL DEFAULT '',
    lat float(10,6) NULL,
    lon float(10,6) NULL,
    url varchar(255) NULL DEFAULT '',
    listingtype varchar(50) NOT NULL DEFAULT '',
    FOREIGN KEY (realtorid) REFERENCES user(id),
    PRIMARY KEY(id) 
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE preferences (
    id int(11) NOT NULL AUTO_INCREMENT,
    listingname varchar(128) DEFAULT '',
    bedrooms varchar(50) NOT NULL DEFAULT '',
    bathrooms varchar(50) NOT NULL DEFAULT '',
    squareft varchar(50) NOT NULL DEFAULT '',
    description text DEFAULT '',
    listingtype varchar(50) NOT NULL DEFAULT '',
    PRIMARY KEY(id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE messages (
    id int(11) NOT NULL AUTO_INCREMENT,
    studentID int(11) NOT NULL,
    realtorID int(11) NOT NULL,
    student_fname varchar(128) NOT NULL DEFAULT '',
    student_lname varchar(128) NOT NULL DEFAULT '',
    realtor_fname varchar(128) NOT NULL DEFAULT '',
    realtor_lname varchar(128) NOT NULL DEFAULT '',
    listing varchar(128) DEFAULT '',
    body varchar(21844) DEFAULT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (studentID) REFERENCES user(id),
    FOREIGN KEY (realtorID) REFERENCES user(id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE listing_image (
    id int(11) NOT NULL AUTO_INCREMENT,
    listingid int(11) NOT NULL,
    image_file varchar(255) NOT NULL DEFAULT "",
    PRIMARY KEY(id),
    FOREIGN KEY (listingid) REFERENCES listing(id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
CREATE TABLE home_image (
    id int(11) NOT NULL AUTO_INCREMENT,
    listingid int(11) NOT NULL,
    image varchar(255) NOT NULL DEFAULT "",
    PRIMARY KEY(id),
    FOREIGN KEY (listingid) REFERENCES listing(id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE map (
    id int(11) NOT NULL AUTO_INCREMENT, 
    listing_id int(11) NOT NULL,
    address varchar(128) NOT NULL DEFAULT '',
    city varchar(64) NOT NULL DEFAULT '',
    state char(2) NOT NULL DEFAULT '',
    zip char(5) NOT NULL DEFAULT '',
    pin_color varchar(20) NOT NULL DEFAULT '',
    listing_url varchar(256) NOT NULL DEFAULT '',
    PRIMARY KEY (id),  
    FOREIGN KEY (listing_id) REFERENCES listing(id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE favorite_listings (
    userid int(11) NOT NULL,
    locationid int(11) NOT NULL,
    listingid int(11) NOT NULL,
    favorite varchar(25) NOT NULL DEFAULT '',
    location int(11) NOT NULL,
    FOREIGN KEY (locationid) REFERENCES map(id),
    FOREIGN KEY (listingid) REFERENCES listing(id),
    FOREIGN KEY (userid) REFERENCES user(id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE listing_log ( 
    realtorid int(11) NOT NULL,
    listingid int(11) NOT NULL,
    date_added DATETIME NOT NULL,
    FOREIGN KEY (realtorid) REFERENCES user(id),
    FOREIGN KEY (listingid) REFERENCES listing(id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
-- -- Verification Process:
-- DROP TABLE realtor;
-- -- Dropping realtor table to create new realtor table with new verification columns
-- CREATE TABLE realtor (
--     userid int(11) NOT NULL, /* Possibly drop the int constraint */
--     address varchar(128) NOT NULL DEFAULT '',
--     city varchar(64) NOT NULL DEFAULT '',
--     state char(2) NOT NULL DEFAULT '',
--     zip char(5) NOT NULL DEFAULT '',
--     phone char(10) DEFAULT NULL,
--     company varchar(128) DEFAULT NULL,
--     FOREIGN KEY (userid) REFERENCES user(id)
--     active tinyint(1) DEFAULT 0,
--     activation_code varchar(255) NOT NULL
--     -- activation_expiry datetime NOT NULL,
--     -- activated_at datetime DEFAULT NULL
-- ) ENGINE=InnoDB DEFAULT CHARSET=latin1;
-- -- Created new realtor table with new verification columns
-- ) ENGINE=InnoDB DEFAULT CHARSET=latin1;


--CREATE TABLE IF NOT EXISTS `data_location` (
--  `id` int(11) NOT NULL AUTO_INCREMENT,
--  `desc` varchar(255) NOT NULL,
--  `lat` float(10,6) NOT NULL,
--  `lon` float(10,6) NOT NULL,
--  PRIMARY KEY (`id`)
--) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;


--INSERT INTO `data_location` (`id`, `desc`, `lat`, `lon`) VALUES
--(1, 'The Village At Muller Park', 39.160640, -86.567870),
--(2, 'The Quarters At Bloomington', 39.163320, -86.552500),
--(3, 'evolve Bloomington', 39.179279, -86.528381),
--(4, 'The Avenue on College', 39.169998, -86.535156),
--(5, 'The Dillon', 39.162708, -86.550507);
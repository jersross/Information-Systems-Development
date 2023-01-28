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




CREATE TABLE user (
    id int(11) NOT NULL AUTO_INCREMENT,
    oauth_provider varchar(15) CHARACTER SET utf8 NOT NULL DEFAULT 'None',
    oauth_uid varchar(25) CHARACTER SET utf8 NOT NULL DEFAULT 'None',
    first_name varchar(50) CHARACTER SET utf8 NOT NULL DEFAULT 'None',
    last_name varchar(50) CHARACTER SET utf8 NOT NULL DEFAULT 'None',  
    email varchar(128) CHARACTER SET utf8 NOT NULL DEFAULT 'None',
    gender varchar(50) CHARACTER SET utf8 NULL DEFAULT NULL,
    locale varchar(10) CHARACTER SET utf8 NULL DEFAULT NULL,
    profile_picture varchar(255) CHARACTER SET utf8 NULL DEFAULT NULL,
    link varchar(255) CHARACTER SET utf8 NOT NULL DEFAULT "None",
    created datetime NOT NULL DEFAULT "None",
    modified datetime NOT NULL DEFAULT "None",
    verifiedEmail int(11) NOT NULL DEFAULT 0,
    user_type varchar(200) NOT NULL DEFAULT "STUDENT",
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE realtor (
    userid int(11) NOT NULL AUTO_INCREMENT,
    address varchar(128) NOT NULL DEFAULT '',
    city varchar(64) NOT NULL DEFAULT '',
    state char(2) NOT NULL DEFAULT '',
    zip char(5) NOT NULL DEFAULT '',
    phone char(10) DEFAULT NULL,
    company varchar(128) DEFAULT NULL,
    FOREIGN KEY (userid) REFERENCES user(id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE listing (
    id int(11) NOT NULL AUTO_INCREMENT,
    listingname varchar(128) DEFAULT NULL,
    bedrooms varchar(50) NOT NULL DEFAULT '',
    bathrooms varchar(50) NOT NULL DEFAULT '',
    squareft varchar(50) NOT NULL DEFAULT '',
    description varchar(256) NOT NULL DEFAULT '',
    listingtype varchar(50) NOT NULL DEFAULT '',
    PRIMARY KEY(id) 
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE preferences (
    id int(11) NOT NULL AUTO_INCREMENT,
    listingname varchar(128) DEFAULT '',
    bedrooms varchar(50) NOT NULL DEFAULT '',
    bathrooms varchar(50) NOT NULL DEFAULT '',
    squareft varchar(50) NOT NULL DEFAULT '',
    description varchar(256) DEFAULT '',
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
    image_file longblob NOT NULL DEFAULT "",
    image_name varchar(128) DEFAULT '',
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

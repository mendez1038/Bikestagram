create database if not exists bikestagram;
use bikestagram;
create table if not exists users (
    id int auto_increment not null,
    role varchar(50) not null,
    name varchar(100) not null,
    surname varchar(100) not null,
    nickname varchar(50) not null unique,
    email varchar(100) not null unique,
    password varchar(255) not null,
    image varchar(255),
    created_at datetime,
    updated_at datetime,
    remember_token varchar(255),
    constraint pk_users primary key (id)
) Engine=InnoDB;

insert into users (role, name, surname, nickname, email, password, created_at, updated_at, remember_token) values
('user', 'John', 'Doe', 'johndoe', 'johndoe@example.com', 'hashed_password', now(), now(), null);
insert into users (role, name, surname, nickname, email, password, created_at, updated_at, remember_token) values
('admin', 'Admin', 'User', 'adminuser', 'adminuser@example.com', 'hashed_password', now(), now(), null);
insert into users (role, name, surname, nickname, email, password, created_at, updated_at, remember_token) values
('user', 'Jane', 'Smith', 'janesmith', 'janesmith@example.com', 'hashed_password', now(), now(), null);
insert into users (role, name, surname, nickname, email, password, created_at, updated_at, remember_token) values
('user', 'Alice', 'Johnson', 'alicej', 'alicej@example.com', 'hashed_password', now(), now(), null);

create table if not exists image (
    id int auto_increment not null,
    users_id int not null,
    image_path varchar(255) not null,
    description text,
    created_at datetime,
    updated_at datetime,
    constraint pk_image primary key (id),
    constraint fk_image_users foreign key (users_id) references users(id) on delete cascade
) Engine=InnoDB;

insert into image (users_id, image_path, description, created_at, updated_at) values
(1, 'images/photo1.jpg', 'A beautiful sunrise', now(), now());
insert into image (users_id, image_path, description, created_at, updated_at) values
(1, 'images/photo2.jpg', 'Mountain biking adventure', now(), now());
insert into image (users_id, image_path, description, created_at, updated_at) values
(1, 'images/photo3.jpg', 'City skyline at night', now(), now());
insert into image (users_id, image_path, description, created_at, updated_at) values
(3, 'images/photo4.jpg', 'Forest trail', now(), now());

create table if not exists comment (
    id int auto_increment not null,
    users_id int not null,
    image_id int not null,
    content text not null,
    created_at datetime,
    updated_at datetime,
    constraint pk_comment primary key (id),
    constraint fk_comment_image foreign key (image_id) references image(id) on delete cascade,
    constraint fk_comment_users foreign key (users_id) references users(id) on delete cascade
) Engine=InnoDB;

insert into comment (users_id, image_id, content, created_at, updated_at) values
(2, 1, 'Amazing photo!', now(), now());
insert into comment (users_id, image_id, content, created_at, updated_at) values
(3, 1, 'Love the colors!', now(), now());
insert into comment (users_id, image_id, content, created_at, updated_at) values
(4, 2, 'Great shot!', now(), now());

create table if not exists likes (
    id int auto_increment not null,
    users_id int not null,
    image_id int not null,
    created_at datetime,
    updated_at datetime,
    constraint pk_like primary key (id),
    constraint fk_like_image foreign key (image_id) references image(id) on delete cascade,
    constraint fk_like_users foreign key (users_id) references users(id) on delete cascade
) Engine=InnoDB;

insert into likes (users_id, image_id, created_at, updated_at) values
(2, 1, now(), now());
insert into likes (users_id, image_id, created_at, updated_at) values
(3, 1, now(), now());
insert into likes (users_id, image_id, created_at, updated_at) values
(4, 2, now(), now());

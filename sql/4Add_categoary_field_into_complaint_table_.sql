ALTER TABLE complaints
ADD COLUMN category VARCHAR(50) NOT NULL DEFAULT 'General' AFTER station_name,
ADD COLUMN route VARCHAR(100) NOT NULL DEFAULT 'Unknown' AFTER category;


ALTER TABLE complaints
ADD COLUMN state VARCHAR(100) AFTER status;

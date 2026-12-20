-- posts.summary was limited to 250 characters on the live database, although
-- db/schema.sql defines it as TEXT, so longer summaries were cut off mid-word
-- (Unity 7, Unity 6.7 LTS, TGA 2026 winners and the AITHERAXIS spotlight).
-- This widens the column to TEXT, as in schema.sql, then restores those four
-- summaries in full, copied from their own migrations.
--
-- Safe to run more than once.
ALTER TABLE posts MODIFY summary TEXT;

UPDATE posts SET summary = 'Unity 7 is coming in Q1 2027, and it is a big one: CoreCLR with .NET 10 and C# 14, near-instant Play Mode, ECS for every GameObject, real-time GI for URP, Neural Rendering and a free CLI and MCP. Here is what is new, what lands early in Unity 6.7 LTS, and how to get your project ready.'
WHERE href = 'Unity-7-What-Game-Developers-Need-To-Know.php';

UPDATE posts SET summary = 'Unity 6.7 LTS is available now! It brings real-time Surface Cache GI, ECS for every GameObject, Method Reload, the Unity CLI, Project Auditor upgrade workflows and native Dictionary serialization, with two years of support. Here is everything game developers need to know.'
WHERE href = 'Unity-6-7-LTS-Released.php';

UPDATE posts SET summary = 'What a night! Grand Theft Auto VI won Game of the Year and eight awards in total, Mina the Hollower won Best Independent Game, Orbitals took Best Debut Indie and Big Walk won two. Here is every winner from The Game Awards 2026, plus the biggest reveals.'
WHERE href = 'Game-Awards-2026-Winners.php';

UPDATE posts SET summary = 'A sci-fi shoot ''em up (shmup) that flips between side-scroller, top-down and 3D mid-game, with bosses that keep changing, a ship that levels up with the story and four-player couch multiplayer. Here is a look at AITHERAXIS: KATABASIS developed by Diego Ceballos, owner of PE Studio.'
WHERE href = 'AITHERAXIS-KATABASIS-Real-Time-Perspective-Shifts-Shoot-Em-Up.php';

<?php

namespace Tests;

use App\Discussion;
use App\Reaction;
use Illuminate\Support\Facades\DB;

class ReactionTest extends BaseTest
{
    private function discussion(): Discussion
    {
        return $this->getTestGroup()->discussions()->firstOrFail();
    }

    private function reactions(Discussion $discussion): array
    {
        return $discussion->reactions()->orderBy('user_id')->pluck('type')->all();
    }

    public function testMemberReactsWithAnyEmoji()
    {
        $discussion = $this->discussion();
        $page = route('groups.discussions.show', [$discussion->group, $discussion]);

        $this->actingAs($this->admin())->visit($page);
        $this->call('POST', route('reaction.store', ['discussion', $discussion->id]), ['reaction' => ' 🦄 ']);
        $this->assertSame(['🦄'], $this->reactions($discussion));

        // reacting again replaces the reaction
        $this->call('GET', route('reaction.react', ['discussion', $discussion->id, '👩🏽‍💻']));
        $this->assertSame(['👩🏽‍💻'], $this->reactions($discussion));

        $this->visit($page)->see('👩🏽‍💻');

        $this->call('GET', route('reaction.unreact', ['discussion', $discussion->id]));
        $this->assertSame([], $this->reactions($discussion));
    }

    public function testTextIsRefused()
    {
        $discussion = $this->discussion();

        $this->actingAs($this->admin());
        $this->call('POST', route('reaction.store', ['discussion', $discussion->id]), ['reaction' => 'nice']);

        $this->assertResponseStatus(302);
        $this->assertSessionHasErrors();
        $this->assertSame([], $this->reactions($discussion));
    }

    public function testEqualReactionsAreCounted()
    {
        $discussion = $this->discussion();
        foreach ([$this->admin(), $this->newbie()] as $user) {
            Reaction::create([
                'reactable_type' => Discussion::class,
                'reactable_id' => $discussion->id,
                'user_id' => $user->id,
                'type' => '🎉',
            ]);
        }

        $this->actingAs($this->admin())
            ->visit(route('groups.discussions.show', [$discussion->group, $discussion]))
            ->seeInElement("#reactions-discussion-{$discussion->id} .border-primary", '2');
    }

    public function testMigrationTurnsNamesIntoEmoji()
    {
        $discussion = $this->discussion();
        $migration = require database_path('migrations/2026_12_27_100000_store_reactions_as_emoji.php');

        // like an installation from before utf8mb4
        DB::table('reactions')->delete();
        DB::statement('ALTER TABLE `reactions` CONVERT TO CHARACTER SET utf8mb3');
        DB::table('reactions')->insert([
            'reactable_type' => Discussion::class,
            'reactable_id' => $discussion->id,
            'user_id' => $this->admin()->id,
            'type' => 'heart',
        ]);

        $migration->up();
        $this->assertSame(['❤️'], $this->reactions($discussion));

        $migration->down();
        $this->assertSame(['heart'], $this->reactions($discussion));

        $migration->up();
        DB::table('reactions')->delete();
    }
}

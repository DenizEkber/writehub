<?php

// database/seeders/ArticleSeeder.php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Comment;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $authors = User::where('role', '!=', 'reader')->get();
        $categories = Category::all();
        $tags = Tag::all();

        $sampleArticles = [
            [
                'title' => 'Getting Started with Laravel 11: A Complete Guide',
                'content' => $this->getLaravelArticleContent(),
                'excerpt' => 'Learn how to build modern web applications with Laravel 11, featuring the latest improvements and best practices for rapid development.',
                'category' => 'Technology',
                'tags' => ['Laravel', 'PHP', 'Web Development', 'Tutorial'],
                'status' => 'published',
            ],
            [
                'title' => 'The Future of Web Design: Trends to Watch in 2024',
                'content' => $this->getDesignArticleContent(),
                'excerpt' => 'Explore the emerging design trends that will shape the web in 2024, from minimalism to interactive experiences.',
                'category' => 'Design',
                'tags' => ['UI Design', 'UX Design', 'Design Systems', 'Typography'],
                'status' => 'published',
            ],
            [
                'title' => 'Building a Successful Startup: Lessons from Silicon Valley',
                'content' => $this->getStartupArticleContent(),
                'excerpt' => 'Key insights and practical advice for entrepreneurs looking to build the next big thing in tech.',
                'category' => 'Business',
                'tags' => ['Startup', 'Entrepreneurship', 'Leadership', 'Investment'],
                'status' => 'published',
            ],
            [
                'title' => 'The Science Behind Productivity: How to Get More Done',
                'content' => $this->getProductivityArticleContent(),
                'excerpt' => 'Evidence-based strategies to boost your productivity and achieve your goals more effectively.',
                'category' => 'Lifestyle',
                'tags' => ['Productivity', 'Self-Improvement', 'Work-Life Balance'],
                'status' => 'published',
            ],
            [
                'title' => 'Understanding Machine Learning: A Beginner\'s Guide',
                'content' => $this->getMLArticleContent(),
                'excerpt' => 'Demystifying machine learning concepts and algorithms for newcomers to the field.',
                'category' => 'Technology',
                'tags' => ['Machine Learning', 'AI', 'Python', 'Tutorial'],
                'status' => 'published',
            ],
        ];

        foreach ($sampleArticles as $articleData) {
            $author = $authors->random();
            $category = $categories->where('name', $articleData['category'])->first();
            
            $article = Article::create([
                'user_id' => $author->id,
                'category_id' => $category->id,
                'title' => $articleData['title'],
                'content' => $articleData['content'],
                'excerpt' => $articleData['excerpt'],
                'status' => $articleData['status'],
                'published_at' => now()->subDays(rand(1, 30)),
                'views_count' => rand(50, 500),
                'likes_count' => rand(5, 50),
                'comments_count' => rand(0, 10),
            ]);

            // Attach tags
            $articleTags = $tags->whereIn('name', $articleData['tags']);
            $article->tags()->attach($articleTags->pluck('id'));

            // Create some comments for each article
            $this->createCommentsForArticle($article);
        }

        // Create some draft articles
        foreach ($authors as $author) {
            Article::factory(2)->create([
                'user_id' => $author->id,
                'category_id' => $categories->random()->id,
                'status' => 'draft',
                'published_at' => null,
            ]);
        }
    }

    private function createCommentsForArticle(Article $article): void
    {
        $readers = User::where('role', 'reader')->limit(5)->get();
        $commentCount = rand(2, 8);

        for ($i = 0; $i < $commentCount; $i++) {
            $comment = Comment::create([
                'article_id' => $article->id,
                'user_id' => $readers->random()->id,
                'content' => $this->getRandomComment(),
                'is_approved' => true,
                'created_at' => now()->subDays(rand(1, 7)),
            ]);

            // Sometimes add a reply
            if (rand(1, 3) === 1) {
                Comment::create([
                    'article_id' => $article->id,
                    'user_id' => $article->user_id, // Author replies
                    'parent_id' => $comment->id,
                    'content' => $this->getRandomReply(),
                    'is_approved' => true,
                    'created_at' => $comment->created_at->addHours(rand(1, 24)),
                ]);
            }
        }
    }

    private function getLaravelArticleContent(): string
    {
        return "
# Getting Started with Laravel 11

Laravel continues to be one of the most popular PHP frameworks, and version 11 brings exciting new features and improvements. In this comprehensive guide, we'll explore everything you need to know to get started with Laravel 11.

## What's New in Laravel 11

Laravel 11 introduces several key improvements:

- **Improved Performance**: Faster routing and middleware processing
- **Enhanced Developer Experience**: Better error pages and debugging tools
- **New Artisan Commands**: More powerful CLI tools for development
- **Updated Dependencies**: Latest versions of Symfony components

## Installation

Getting started with Laravel 11 is straightforward. First, ensure you have PHP 8.1 or higher installed, then use Composer to create a new Laravel project:

```bash
composer create-project laravel/laravel my-project
cd my-project
php artisan serve
```

## Key Features

### Eloquent ORM
Laravel's Eloquent ORM makes database interactions elegant and intuitive. Define your models and relationships with simple, expressive syntax.

### Blade Templating
The Blade templating engine provides a powerful yet simple way to create dynamic views with inheritance and components.

### Artisan Console
Laravel's command-line interface includes dozens of helpful commands for common development tasks.

## Best Practices

When working with Laravel 11, follow these best practices:

1. **Use Form Requests** for validation
2. **Implement Repository Pattern** for complex data logic
3. **Leverage Service Providers** for application bootstrapping
4. **Write Tests** for your application logic

Laravel 11 continues the framework's tradition of making web development enjoyable and productive. With its elegant syntax and powerful features, it's an excellent choice for modern web applications.
        ";
    }

    private function getDesignArticleContent(): string
    {
        return "
# The Future of Web Design: Trends to Watch in 2024

Web design is constantly evolving, and 2024 promises to bring exciting new trends that will reshape how we create digital experiences. Let's explore the key trends that will define web design this year.

## Minimalism with Purpose

The minimalist approach continues to dominate, but with a twist. Designers are focusing on purposeful minimalism that serves user needs while maintaining visual appeal.

### Key Elements:
- Clean, uncluttered interfaces
- Strategic use of whitespace
- Bold typography as a design element
- Limited color palettes with high impact

## Interactive and Immersive Experiences

Static websites are becoming a thing of the past. Users now expect interactive elements that engage and delight.

### Emerging Techniques:
- Micro-interactions that provide feedback
- Parallax scrolling done right
- 3D elements and WebGL experiences
- Voice user interfaces (VUI)

## Accessibility-First Design

Inclusive design is no longer optional. It's becoming a standard practice that benefits all users.

### Best Practices:
- High contrast ratios for better readability
- Keyboard navigation support
- Screen reader compatibility
- Alternative text for images

## Dark Mode and Adaptive Interfaces

Dark mode has evolved from a trend to an expectation. Modern websites adapt to user preferences automatically.

### Implementation Tips:
- System preference detection
- Toggle switches for user control
- Careful color selection for dark themes
- Consistent branding across modes

The future of web design is bright, with technology enabling more personalized and accessible experiences than ever before.
        ";
    }

    private function getStartupArticleContent(): string
    {
        return "
# Building a Successful Startup: Lessons from Silicon Valley

Starting a company is one of the most challenging yet rewarding experiences an entrepreneur can undertake. Having worked with dozens of startups in Silicon Valley, I've identified key patterns that separate successful ventures from those that fail.

## The Foundation: Problem-Solution Fit

Before anything else, you must identify a real problem worth solving. The best startups don't create needs; they address existing pain points that people are already experiencing.

### Validation Steps:
1. **Customer Interviews**: Talk to 100+ potential users
2. **Market Research**: Understand the competitive landscape
3. **MVP Testing**: Build the minimum viable product
4. **Iteration**: Refine based on user feedback

## Building the Right Team

Your team is your most valuable asset. In the early stages, cultural fit is often more important than perfect skill matches.

### Key Roles to Fill:
- **Technical Co-founder**: Someone who can build your product
- **Business Co-founder**: Someone who understands the market
- **Design Leader**: Someone who cares about user experience

## Fundraising Strategy

Not every startup needs venture capital. Consider your options carefully:

### Funding Sources:
- **Bootstrapping**: Self-funding for control and flexibility
- **Angel Investors**: Individual investors who provide guidance
- **Venture Capital**: For rapid scaling and market dominance
- **Crowdfunding**: For consumer products with broad appeal

## Growth and Scaling

Once you've found product-market fit, the focus shifts to sustainable growth.

### Growth Strategies:
- Content marketing for organic acquisition
- Referral programs to leverage existing users
- Partnerships for distribution channels
- Performance marketing for paid acquisition

## Common Pitfalls to Avoid

Learn from others' mistakes:

1. **Premature Scaling**: Growing too fast without solid foundations
2. **Ignoring Metrics**: Not tracking the right key performance indicators
3. **Feature Bloat**: Adding too many features too quickly
4. **Poor Communication**: Not maintaining transparency with stakeholders

Remember, building a startup is a marathon, not a sprint. Focus on creating value for your users, and success will follow.
        ";
    }

    private function getProductivityArticleContent(): string
    {
        return "
# The Science Behind Productivity: How to Get More Done

Productivity isn't just about working harder—it's about working smarter. Research in cognitive science and psychology has revealed evidence-based strategies that can dramatically improve your efficiency and output.

## Understanding Your Brain

Your brain isn't designed for the modern workplace. Understanding its limitations helps you work with, not against, your natural patterns.

### Cognitive Load Theory
Your working memory can only hold 7±2 items at once. This means:
- Break complex tasks into smaller chunks
- Use external tools to offload information
- Avoid multitasking on complex tasks

### Attention Restoration
Your brain needs regular breaks to maintain focus:
- Take a 5-minute break every 25 minutes (Pomodoro Technique)
- Spend time in nature when possible
- Practice mindfulness or meditation

## The Power of Systems

Successful people don't rely on motivation—they rely on systems that make good choices automatic.

### Building Effective Systems:
1. **Capture Everything**: Use a trusted system to record all tasks and ideas
2. **Regular Reviews**: Weekly planning sessions to align actions with goals
3. **Standardized Processes**: Create templates for recurring tasks
4. **Environmental Design**: Shape your workspace to promote focus

## Energy Management

Time management is important, but energy management is critical. Your energy levels fluctuate throughout the day in predictable patterns.

### Optimizing Your Energy:
- **Peak Hours**: Schedule your most important work during high-energy periods
- **Low Energy Tasks**: Use afternoon lulls for administrative work
- **Recovery Periods**: Build in time for restoration and reflection

## The Role of Technology

Technology can be a productivity enhancer or destroyer. The key is intentional use.

### Productive Technology Habits:
- Turn off non-essential notifications
- Use website blockers during focus time
- Leverage automation for routine tasks
- Choose tools that integrate well together

## Measuring What Matters

You can't improve what you don't measure. Track the right metrics to ensure your productivity efforts are paying off.

### Key Metrics:
- **Output Quality**: Not just quantity, but the value created
- **Deep Work Hours**: Time spent on cognitively demanding tasks
- **Recovery Time**: Ensuring adequate rest and restoration
- **Goal Progress**: Regular check-ins on long-term objectives

Remember, productivity is deeply personal. Experiment with different approaches and find what works for your unique situation and goals.
        ";
    }

    private function getMLArticleContent(): string
    {
        return "
# Understanding Machine Learning: A Beginner's Guide

Machine Learning (ML) might seem intimidating, but it's becoming increasingly accessible. This guide will help you understand the fundamentals and get started with practical applications.

## What is Machine Learning?

Machine Learning is a subset of artificial intelligence that enables computers to learn and make decisions from data without being explicitly programmed for every scenario.

### Types of Machine Learning:

#### Supervised Learning
- Uses labeled training data
- Predicts outcomes for new data
- Examples: Email spam detection, image classification

#### Unsupervised Learning
- Finds patterns in unlabeled data
- Discovers hidden structures
- Examples: Customer segmentation, recommendation systems

#### Reinforcement Learning
- Learns through trial and error
- Receives feedback through rewards/penalties
- Examples: Game playing, autonomous vehicles

## Key Concepts

### Algorithms
Different problems require different approaches:
- **Linear Regression**: For predicting continuous values
- **Decision Trees**: For classification problems
- **Neural Networks**: For complex pattern recognition
- **Clustering**: For grouping similar data points

### Training and Testing
- **Training Data**: Used to teach the algorithm
- **Testing Data**: Used to evaluate performance
- **Validation**: Ensures the model generalizes well

## Getting Started

### Prerequisites
- Basic programming knowledge (Python recommended)
- Understanding of statistics and probability
- Curiosity and willingness to experiment

### Tools and Libraries
- **Python**: The most popular language for ML
- **Scikit-learn**: Great for beginners
- **Pandas**: For data manipulation
- **Matplotlib**: For data visualization
- **Jupyter Notebooks**: For interactive development

## Your First ML Project

Let's walk through a simple example: predicting house prices based on features like size, location, and age.

### Steps:
1. **Data Collection**: Gather historical house sale data
2. **Data Cleaning**: Remove errors and inconsistencies
3. **Feature Selection**: Choose relevant input variables
4. **Model Training**: Teach the algorithm using training data
5. **Evaluation**: Test accuracy on unseen data
6. **Deployment**: Use the model to make predictions

## Common Pitfalls

### Overfitting
When a model performs well on training data but poorly on new data:
- Solution: Use cross-validation and regularization

### Data Quality Issues
Poor quality data leads to poor results:
- Solution: Invest time in data cleaning and validation

### Bias in Data
Models can perpetuate existing biases:
- Solution: Carefully examine your data sources and outcomes

## Next Steps

Once you grasp the basics:
1. Take online courses (Coursera, edX, Udacity)
2. Work on personal projects with real data
3. Participate in competitions (Kaggle)
4. Join ML communities and forums
5. Stay updated with latest research and trends

Machine Learning is a powerful tool that's reshaping industries. Start with simple projects, focus on understanding the fundamentals, and gradually tackle more complex problems. The key is consistent practice and continuous learning.
        ";
    }

    private function getRandomComment(): string
    {
        $comments = [
            "Great article! This really helped me understand the topic better.",
            "Thanks for sharing your insights. I'll definitely try implementing these ideas.",
            "Excellent breakdown of complex concepts. Very well written!",
            "This is exactly what I was looking for. Bookmarking for future reference.",
            "Love the practical examples you included. Makes it much easier to follow.",
            "Interesting perspective! I hadn't thought about it this way before.",
            "Very thorough explanation. You covered all the important points.",
            "This article came at the perfect time. I was just struggling with this topic.",
            "Clear and concise writing. I appreciate the structured approach.",
            "Outstanding work! Looking forward to more articles like this."
        ];

        return $comments[array_rand($comments)];
    }

    private function getRandomReply(): string
    {
        $replies = [
            "Thank you for the kind words! I'm glad you found it helpful.",
            "I appreciate the feedback. Let me know if you have any questions!",
            "Thanks for reading! I'd love to hear about your experience implementing these ideas.",
            "Glad you enjoyed it! I'm working on more content along these lines.",
            "Thank you! Feel free to share any specific challenges you're facing.",
            "I'm happy it was useful. Don't hesitate to reach out if you need clarification on anything."
        ];

        return $replies[array_rand($replies)];
    }
}
# Cascade Questionnaire

A Magento 2 module that adds a multi-step questionnaire component to the Hyva CMS editor. CMS users can build questionnaires with configurable steps and questions, while submissions are stored in the database, emailed to a configurable recipient, and viewable in an admin grid.

## Requirements

- Magento 2.4+
- Hyva Theme with CMS module (`hyva-themes/commerce-module-cms`)
- PHP 8.1+

## Installation

1. Copy the module to `app/code/Cascade/Questionnaire/`
2. Run:
   ```bash
   bin/magento setup:upgrade
   bin/magento cache:flush
   ```

## CMS Component Structure

The module registers three nested Hyva CMS components:

| Component | Role | Children |
|---|---|---|
| **Questionnaire** | Parent container with progress bar, navigation, and submission logic | Steps |
| **Step** | A screen/page within the questionnaire | Questions |
| **Question** | A form field (text, textarea, select, radio, checkbox) | None |

### Questionnaire Fields

**Content:**
- **Title** - Heading displayed above the form
- **Identifier** - Unique ID for admin reference (e.g. `bathroom-consultation`)
- **Submit Button Text** - Default: "Submit"
- **Success Message** - Shown after submission

**Design:**
- **Accent Colour** - Progress bar and button colour. Default: `#b0945f`

### Step Fields

- **Step Title** - Heading for the step
- **Step Description** - Optional description text

### Question Fields

- **Question Label** - The question text
- **Question Type** - `text`, `textarea`, `select`, `radio`, or `checkbox`
- **Options** - One option per line (for select, radio, checkbox types)
- **Required** - Whether the field must be filled
- **Placeholder** - Placeholder text (for text/textarea types)

## Frontend Behaviour

- Multi-step form with progress bar and step counter
- Client-side validation per step via Alpine.js
- Built-in email address field on the final step
- Smooth step transitions with animation
- Submissions sent via AJAX (no page reload)
- Success message displayed after submission

## Email Notifications

When enabled, an email is sent to the configured recipient for each submission. The email includes all questions and answers formatted in a readable layout.

### Configuration

**Stores > Configuration > Cascade > Questionnaire > Email Notifications:**

| Setting | Description |
|---|---|
| Enable Email Notifications | Yes/No |
| Notification Recipient Email | Email address that receives submissions |
| Email Sender | Store email identity (General, Sales, etc.) |
| Email Template | Customisable via Marketing > Email Templates |

## Admin Grid

View all submissions at **Marketing > Questionnaire Submissions**.

**Grid columns:** ID, Questionnaire Identifier, Customer Email, Store, Date

Click **View** on any row to see the full submission with all questions and answers.

## Database

The module creates a single table: `cd_questionnaire_submission`

| Column | Type |
|---|---|
| `entity_id` | Primary key |
| `questionnaire_id` | Questionnaire identifier from CMS component |
| `customer_email` | Submitter's email address |
| `response_data` | JSON containing all steps, questions, and answers |
| `store_id` | Store view ID |
| `created_at` | Submission timestamp |

## ACL Resources

- `Cascade_Questionnaire::submissions` - Access to the admin submissions grid
- `Cascade_Questionnaire::config` - Access to system configuration

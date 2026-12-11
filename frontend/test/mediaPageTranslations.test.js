import assert from 'node:assert/strict'
import test from 'node:test'
import { translations } from '../src/i18n/translations.js'

const mediaPageKeys = [
  'Magazines', 'Songs by Grade', 'Dhamma School Songs',
  'Loading media', 'Unable to load media', 'Media unavailable',
  'No magazines yet', 'No songs yet', 'No grades yet', 'No Dhamma School songs yet',
  'Close viewer',
  'Read magazine', 'Download PDF', 'PDF preview unavailable', 'Choose a grade',
  'Select grade', 'Previous page', 'Next page', 'Audio unavailable', 'Listen', 'Try again',
  'Magazine page introduction', 'Songs by Grade introduction',
  'Dhamma School Songs introduction', 'Magazine collection', 'All songs',
  'Songs for learning and reflection', 'Published magazines', 'Magazine', 'Read', 'grades',
  'Magazine cover', 'Loading PDF', 'PDF preview fallback', 'Download', 'A quiet place for songs shared by our Dhamma School community.',
]

test('media page labels have non-empty English and Burmese translations', () => {
  for (const language of ['en', 'my']) {
    for (const key of mediaPageKeys) {
      assert.equal(typeof translations[language][key], 'string', `${language}.${key} must be a string`)
      assert.ok(translations[language][key].trim(), `${language}.${key} must not be empty`)
    }
  }
})

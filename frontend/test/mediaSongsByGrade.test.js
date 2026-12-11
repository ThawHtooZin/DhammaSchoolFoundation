import test from 'node:test'
import assert from 'node:assert/strict'
import { getDhammaSongs, getGradeSongs, getGrades } from '../src/services/mediaApi.js'
import { translations } from '../src/i18n/translations.js'

test('songs by grade and Dhamma School Songs use isolated API collections', async () => {
  const previousFetch = globalThis.fetch
  const paths = []
  globalThis.fetch = async (url) => {
    paths.push(url)
    return new Response(JSON.stringify({ data: [], links: {}, meta: {} }), { status: 200 })
  }
  try {
    await getGrades()
    await getGradeSongs(12)
    await getDhammaSongs()
    assert.match(paths[0], /\/api\/media\/grades$/)
    assert.match(paths[1], /\/api\/media\/grades\/12\/songs$/)
    assert.match(paths[2], /\/api\/media\/dhamma-songs$/)
  } finally {
    globalThis.fetch = previousFetch
  }
})

test('grade audio experience copy is available in both supported languages', () => {
  for (const language of ['en', 'my']) {
    for (const key of ['Songs by Grade introduction', 'Choose a grade', 'grades', 'Select grade', 'No songs yet', 'Listen', 'Audio unavailable']) {
      assert.ok(translations[language][key]?.trim(), `${language}.${key} must be translated`)
    }
  }
})
